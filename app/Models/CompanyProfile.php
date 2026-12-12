<?php

namespace App\Models;

use App\Support\ImageHelper;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $table = 'company_profiles';

    protected $fillable = [
        'nama_perusahaan',
        'tagline',
        'telepon',
        'email',
        'logo',
        'alamat',
        'jam_operasional',
        'tentang',
        'visi',
        'misi',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        return ImageHelper::resolve($this->logo);
    }
}
