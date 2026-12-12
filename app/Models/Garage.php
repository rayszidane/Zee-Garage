<?php

namespace App\Models;

use App\Support\ImageHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Garage extends Model
{
    use HasFactory;

    protected $table = 'garages';

    protected $fillable = [
        'nama_cabang',
        'kota',
        'alamat',
        'telepon',
        'jam_operasional',
        'spesialisasi',
        'gambar',
        'status',
    ];

    public function getGambarUrlAttribute(): string
    {
        return ImageHelper::resolve($this->gambar) ?? '';
    }
}
