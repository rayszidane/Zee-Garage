<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Garage;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ZeeGarageBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Zee Garage');
        $this->get('/about')->assertStatus(200)->assertSee('Visi Perusahaan');
        $this->get('/lokasi')->assertStatus(200)->assertSee('Zee Garage BSD City');
        $this->get('/lokasi/1')->assertStatus(200);
        $this->get('/contact')->assertStatus(200)->assertSee('Kirim Pesan');

        $article = Article::first();
        $this->get('/artikel/' . $article->slug)->assertStatus(200)->assertSee($article->judul);
    }

    public function test_contact_form_validates_and_stores_message(): void
    {
        $this->post('/contact', [])->assertSessionHasErrors(['nama', 'email', 'telepon', 'cabang_tujuan', 'pesan']);

        $this->post('/contact', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon' => '081234567890',
            'cabang_tujuan' => 'Zee Garage BSD City',
            'pesan' => 'Mau tanya estimasi servis berkala.',
        ])->assertRedirect('/contact')->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'budi@example.com',
            'cabang_tujuan' => 'Zee Garage BSD City',
        ]);
    }

    public function test_admin_routes_protected_by_manual_session_middleware(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/garages')->assertRedirect('/login');
        $this->get('/admin/articles')->assertRedirect('/login');
        $this->get('/admin/profile')->assertRedirect('/login');
        $this->get('/admin/services')->assertRedirect('/login');
        $this->get('/admin/galleries')->assertRedirect('/login');
    }

    public function test_manual_login_hash_check_and_logout_flow(): void
    {
        $user = User::where('email', 'admin@zeegarage.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('password123', $user->password));

        // Invalid password rejected
        $this->post('/login', [
            'email' => 'admin@zeegarage.com',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('email');
        $this->assertFalse((bool) session('admin_logged_in'));

        // Valid login sets session and opens dashboard
        $this->post('/login', [
            'email' => 'admin@zeegarage.com',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Dashboard Admin');

        // Logout clears session and blocks admin again
        $this->post('/logout')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_garage_crud_upload_and_pdf_export(): void
    {
        $this->post('/login', [
            'email' => 'admin@zeegarage.com',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        // Create with uploaded image
        $file = UploadedFile::fake()->image('cabang.jpg', 400, 300);
        $this->post('/admin/garages', [
            'nama_cabang' => 'Zee Garage Bekasi Timur',
            'kota' => 'Bekasi',
            'alamat' => 'Jl. Ahmad Yani No. 12',
            'telepon' => '0811-0000-999',
            'jam_operasional' => '08.00 - 18.00 WIB',
            'spesialisasi' => 'Tune-up & Spooring',
            'status' => 'Aktif',
            'gambar' => $file,
        ])->assertRedirect('/admin/garages');

        $garage = Garage::where('nama_cabang', 'Zee Garage Bekasi Timur')->first();
        $this->assertNotNull($garage);
        $this->assertFileExists(public_path($garage->gambar));

        // Update
        $this->put('/admin/garages/' . $garage->id, [
            'nama_cabang' => 'Zee Garage Bekasi Barat',
            'kota' => 'Bekasi',
            'alamat' => 'Jl. Ahmad Yani No. 99',
            'telepon' => '0811-0000-999',
            'jam_operasional' => '08.00 - 19.00 WIB',
            'spesialisasi' => 'Dyno & Remap',
            'status' => 'Aktif',
        ])->assertRedirect('/admin/garages');

        $this->assertDatabaseHas('garages', ['nama_cabang' => 'Zee Garage Bekasi Barat']);

        // PDF Export returns valid PDF
        $pdfResponse = $this->get('/admin/garages/export-pdf');
        $pdfResponse->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        // Delete (cleans up uploaded image)
        $uploadedPath = public_path($garage->gambar);
        $this->delete('/admin/garages/' . $garage->id)->assertRedirect('/admin/garages');
        $this->assertDatabaseMissing('garages', ['id' => $garage->id]);
        $this->assertFileDoesNotExist($uploadedPath);
    }

    public function test_admin_articles_services_galleries_and_profile_crud(): void
    {
        $this->post('/login', [
            'email' => 'admin@zeegarage.com',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        // Article CRUD with image upload
        $articleImg = UploadedFile::fake()->image('artikel.png', 400, 300);
        $this->post('/admin/articles', [
            'judul' => 'Tips Merawat Mesin Turbo',
            'kategori' => 'Tips Perawatan',
            'ringkasan' => 'Panduan singkat merawat turbo agar awet.',
            'konten' => 'Gunakan oli berkualitas tinggi dan lakukan pendinginan mesin sebelum dimatikan.',
            'status' => 'Published',
            'gambar' => $articleImg,
        ])->assertRedirect('/admin/articles');

        $article = Article::where('judul', 'Tips Merawat Mesin Turbo')->first();
        $this->assertNotNull($article);
        $this->delete('/admin/articles/' . $article->id)->assertRedirect('/admin/articles');

        // Service CRUD
        $this->post('/admin/services', [
            'nama_layanan' => 'Flushing Oli Transmisi Matic',
            'jenis' => 'Mesin & Transmisi',
            'harga' => 850000,
            'fasilitas' => 'ATF Machine Flushing, Oli Matic 8L, Reset Adaptasi TCU',
            'status' => 'Aktif',
        ])->assertRedirect('/admin/services');

        $service = Service::where('nama_layanan', 'Flushing Oli Transmisi Matic')->first();
        $this->assertNotNull($service);
        $this->delete('/admin/services/' . $service->id)->assertRedirect('/admin/services');

        // Gallery CRUD with image upload
        $galleryImg = UploadedFile::fake()->image('galeri.jpg', 500, 400);
        $this->post('/admin/galleries', [
            'judul' => 'Foto Uji Dyno',
            'kategori' => 'Dyno Tuning',
            'deskripsi' => 'Pengujian tenaga mesin.',
            'status' => 'Tampil',
            'gambar' => $galleryImg,
        ])->assertRedirect('/admin/galleries');

        $gallery = Gallery::where('judul', 'Foto Uji Dyno')->first();
        $this->assertNotNull($gallery);
        $this->delete('/admin/galleries/' . $gallery->id)->assertRedirect('/admin/galleries');

        // Company Profile update
        $this->put('/admin/profile', [
            'nama_perusahaan' => 'Zee Garage Pro',
            'tagline' => 'Tagline Baru Teruji',
            'telepon' => '+62 811-9999-000',
            'email' => 'admin@zeegarage.com',
            'alamat' => 'Jl. Raya BSD Utama',
            'jam_operasional' => '08.00 - 20.00 WIB',
            'tentang' => 'Tentang Zee Garage Pro yang baru.',
            'visi' => 'Visi terbaru perusahaan.',
            'misi' => "Misi pertama\nMisi kedua",
        ])->assertRedirect('/admin/profile');

        $this->assertEquals('Zee Garage Pro', CompanyProfile::first()->nama_perusahaan);
    }
}
