<?php

namespace App\Models;

use App\Support\ImageHelper;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'konten',
        'gambar',
        'status',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        return ImageHelper::resolve($this->gambar);
    }
}
