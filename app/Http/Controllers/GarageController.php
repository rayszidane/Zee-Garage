<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Garage;
use App\Models\Service;
use Illuminate\Http\Request;

class GarageController extends Controller
{
    /**
     * Menu 1: Beranda (Home)
     */
    public function home()
    {
        $profile = CompanyProfile::first();
        $totalCabang = Garage::where('status', 'Aktif')->count();
        $services = Service::where('status', 'Aktif')->orderBy('id', 'asc')->get();
        $articles = Article::where('status', 'Published')->latest()->take(3)->get();
        $galleries = Gallery::where('status', 'Tampil')->latest()->take(4)->get();

        return view('pages.home', compact('profile', 'totalCabang', 'services', 'articles', 'galleries'));
    }

    /**
     * Menu 2: Tentang Kami (About)
     */
    public function about()
    {
        $profile = CompanyProfile::first();
        $totalCabang = Garage::where('status', 'Aktif')->count();

        return view('pages.about', compact('profile', 'totalCabang'));
    }

    /**
     * Menu 3: Daftar Lokasi (Menu Objek Utama Tugas)
     */
    public function index()
    {
        $garages = Garage::where('status', 'Aktif')->orderBy('id', 'asc')->get();

        return view('pages.lokasi', compact('garages'));
    }

    /**
     * Detail Cabang
     */
    public function show($id)
    {
        $garage = Garage::findOrFail($id);

        return view('pages.lokasi-detail', compact('garage'));
    }

    /**
     * Detail Artikel / Berita
     */
    public function articleShow(string $slug)
    {
        $article = Article::where('slug', $slug)->where('status', 'Published')->firstOrFail();
        $otherArticles = Article::where('status', 'Published')->where('id', '!=', $article->id)->latest()->take(3)->get();

        return view('pages.article-detail', compact('article', 'otherArticles'));
    }

    /**
     * Menu 4: Kontak (Contact)
     */
    public function contact()
    {
        $profile = CompanyProfile::first();
        $cabangs = Garage::where('status', 'Aktif')->orderBy('id', 'asc')->get();

        return view('pages.contact', compact('profile', 'cabangs'));
    }

    /**
     * Kirim Pesan / Kontak
     */
    public function contactSend(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'telepon' => 'required|string|max:20',
            'cabang_tujuan' => 'required|string|max:150',
            'pesan' => 'required|string|max:1000',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'telepon.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'cabang_tujuan.required' => 'Cabang tujuan wajib dipilih.',
            'pesan.required' => 'Pesan atau pertanyaan wajib diisi.',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('contact')->with('success', 'Pesan berhasil dikirim ke ' . $validated['cabang_tujuan'] . '!');
    }
}
