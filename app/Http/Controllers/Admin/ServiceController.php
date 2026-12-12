<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\ImageHelper;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::query();

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_layanan', 'like', "%{$keyword}%")
                    ->orWhere('jenis', 'like', "%{$keyword}%")
                    ->orWhere('fasilitas', 'like', "%{$keyword}%");
            });
        }

        $services = $query->orderBy('id', 'asc')->get();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:150',
            'jenis' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'required|string|max:600',
            'status' => 'required|in:Aktif,Nonaktif',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'jenis.required' => 'Jenis layanan wajib diisi.',
            'harga.required' => 'Tarif / harga wajib diisi.',
            'harga.integer' => 'Tarif / harga harus berupa angka.',
            'fasilitas.required' => 'Deskripsi fasilitas wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = ImageHelper::upload($request->file('gambar'), 'services');
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Produk / Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:150',
            'jenis' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'required|string|max:600',
            'status' => 'required|in:Aktif,Nonaktif',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'jenis.required' => 'Jenis layanan wajib diisi.',
            'harga.required' => 'Tarif / harga wajib diisi.',
            'harga.integer' => 'Tarif / harga harus berupa angka.',
            'fasilitas.required' => 'Deskripsi fasilitas wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
            ImageHelper::deleteIfLocal($service->gambar);
            $validated['gambar'] = ImageHelper::upload($request->file('gambar'), 'services');
        } else {
            unset($validated['gambar']);
        }

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Produk / Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        ImageHelper::deleteIfLocal($service->gambar);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Produk / Layanan berhasil dihapus.');
    }
}
