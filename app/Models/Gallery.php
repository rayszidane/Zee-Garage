<?php

namespace App\Models;

use App\Support\ImageHelper;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'galleries';

    protected $fillable = [
        'judul',
        'kategori',
        'deskripsi',
        'gambar',
        'status',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        return ImageHelper::resolve($this->gambar);
    }
}
