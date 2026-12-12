<?php

namespace Tests\Feature;

use App\Models\Garage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GarageTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleGarage(): Garage
    {
        return Garage::create([
            'nama_cabang' => 'Zee Garage BSD City',
            'kota' => 'Tangerang Selatan',
            'alamat' => 'Jl. BSD Grand Boulevard Kav. Commercial No. 01',
            'telepon' => '0811-9876-001',
            'jam_operasional' => '07.30 - 20.00 WIB',
            'spesialisasi' => 'Supercar & ECU Remapping',
            'gambar' => 'https://example.com/image.jpg',
        ]);
    }

    public function test_home_page_can_be_rendered(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSeeText('Zee Garage');
    }

    public function test_about_page_can_be_rendered(): void
    {
        $this->createSampleGarage();

        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSeeText('Visi & Misi');
    }

    public function test_lokasi_index_page_can_be_rendered(): void
    {
        $garage = $this->createSampleGarage();

        $response = $this->get(route('lokasi.index'));

        $response->assertStatus(200);
        $response->assertSeeText($garage->nama_cabang);
        $response->assertSeeText($garage->kota);
        $response->assertSeeText($garage->spesialisasi);
    }

    public function test_lokasi_detail_page_can_be_rendered(): void
    {
        $garage = $this->createSampleGarage();

        $response = $this->get(route('lokasi.show', $garage->id));

        $response->assertStatus(200);
        $response->assertSeeText($garage->nama_cabang);
        $response->assertSeeText($garage->alamat);
    }

    public function test_lokasi_detail_returns_404_for_non_existent_id(): void
    {
        $response = $this->get(route('lokasi.show', 9999));

        $response->assertStatus(404);
    }

    public function test_contact_page_can_be_rendered(): void
    {
        $this->createSampleGarage();

        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSeeText('Kontak');
    }

    public function test_contact_form_submission_success(): void
    {
        $response = $this->post(route('contact.send'), [
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'telepon' => '08123456789',
            'cabang_tujuan' => 'BSD',
            'pesan' => 'Mohon info jam operasional.',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('success');
    }

    public function test_contact_form_validation_failure(): void
    {
        $response = $this->post(route('contact.send'), []);

        $response->assertSessionHasErrors(['nama', 'email', 'telepon', 'cabang_tujuan', 'pesan']);
    }
}
