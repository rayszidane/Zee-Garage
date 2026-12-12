<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Garage;
use App\Support\ImageHelper;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class GarageCrudController extends Controller
{
    public function index(Request $request)
    {
        $query = Garage::query();

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_cabang', 'like', "%{$keyword}%")
                    ->orWhere('kota', 'like', "%{$keyword}%")
                    ->orWhere('spesialisasi', 'like', "%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%");
            });
        }

        $garages = $query->orderBy('id', 'asc')->get();

        return view('admin.garages.index', compact('garages'));
    }

    public function create()
    {
        return view('admin.garages.form', ['garage' => new Garage()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_cabang' => 'required|string|max:150',
            'kota' => 'required|string|max:100',
            'alamat' => 'required|string|max:500',
            'telepon' => 'required|string|max:30',
            'jam_operasional' => 'required|string|max:100',
            'spesialisasi' => 'required|string|max:200',
            'status' => 'required|in:Aktif,Nonaktif',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_cabang.required' => 'Nama cabang wajib diisi.',
            'kota.required' => 'Kota wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'gambar.required' => 'Foto cabang wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $validated['gambar'] = ImageHelper::upload($request->file('gambar'), 'garages');

        Garage::create($validated);

        return redirect()->route('admin.garages.index')->with('success', 'Data cabang berhasil ditambahkan.');
    }

    public function edit(Garage $garage)
    {
        return view('admin.garages.form', compact('garage'));
    }

    public function update(Request $request, Garage $garage)
    {
        $validated = $request->validate([
            'nama_cabang' => 'required|string|max:150',
            'kota' => 'required|string|max:100',
            'alamat' => 'required|string|max:500',
            'telepon' => 'required|string|max:30',
            'jam_operasional' => 'required|string|max:100',
            'spesialisasi' => 'required|string|max:200',
            'status' => 'required|in:Aktif,Nonaktif',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_cabang.required' => 'Nama cabang wajib diisi.',
            'kota.required' => 'Kota wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
            ImageHelper::deleteIfLocal($garage->gambar);
            $validated['gambar'] = ImageHelper::upload($request->file('gambar'), 'garages');
        } else {
            unset($validated['gambar']);
        }

        $garage->update($validated);

        return redirect()->route('admin.garages.index')->with('success', 'Data cabang berhasil diperbarui.');
    }

    public function destroy(Garage $garage)
    {
        ImageHelper::deleteIfLocal($garage->gambar);
        $garage->delete();

        return redirect()->route('admin.garages.index')->with('success', 'Data cabang berhasil dihapus.');
    }

    /**
     * Export Laporan Data Cabang ke PDF menggunakan DomPDF.
     */
    public function exportPdf()
    {
        $garages = Garage::orderBy('id', 'asc')->get();
        $profile = CompanyProfile::first();

        $pdf = Pdf::loadView('admin.garages.pdf', [
            'garages' => $garages,
            'profile' => $profile,
            'printedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-cabang-zee-garage.pdf');
    }
}
