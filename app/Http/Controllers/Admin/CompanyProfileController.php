<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Support\ImageHelper;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfile::first() ?? new CompanyProfile([
            'nama_perusahaan' => 'Zee Garage',
            'tagline' => 'Performa Maksimal, Perawatan Total',
            'telepon' => '+62 811-9876-001',
            'email' => 'cs@zeegarage.co.id',
            'alamat' => 'Jl. BSD Grand Boulevard Kav. Commercial No. 01, BSD City, Tangerang Selatan',
            'jam_operasional' => 'Senin - Sabtu: 08.00 - 18.00 WIB',
            'tentang' => '',
            'visi' => '',
            'misi' => '',
        ]);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'tagline' => 'required|string|max:250',
            'telepon' => 'required|string|max:30',
            'email' => 'required|email|max:120',
            'alamat' => 'required|string|max:500',
            'jam_operasional' => 'required|string|max:120',
            'tentang' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'tagline.required' => 'Tagline wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email resmi wajib diisi.',
            'email.email' => 'Format email resmi tidak valid.',
            'alamat.required' => 'Alamat kantor pusat wajib diisi.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'tentang.required' => 'Deskripsi tentang perusahaan wajib diisi.',
            'visi.required' => 'Visi perusahaan wajib diisi.',
            'misi.required' => 'Misi perusahaan wajib diisi.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);

        $profile = CompanyProfile::first();

        if ($request->hasFile('logo')) {
            if ($profile) {
                ImageHelper::deleteIfLocal($profile->logo);
            }
            $validated['logo'] = ImageHelper::upload($request->file('logo'), 'logo');
        } else {
            unset($validated['logo']);
        }

        if ($profile) {
            $profile->update($validated);
        } else {
            CompanyProfile::create($validated);
        }

        return redirect()->route('admin.profile.edit')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
