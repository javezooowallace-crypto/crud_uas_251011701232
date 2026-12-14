<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = ['title', 'description', 'features', 'instagram', 'tiktok'];

    protected $casts = [
        'features' => 'array',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'title'       => 'Tentang RumahKu Perabot',
            'description' => 'Kami menyediakan perabot rumah berkualitas dengan harga transparan.',
            'features'    => [
                ['icon' => 'fa-solid fa-circle-check', 'title' => 'Kualitas Terjamin',  'text' => 'Setiap perabot dipilih dari bahan terbaik dan tahan lama.'],
                ['icon' => 'fa-solid fa-money-bill',   'title' => 'Harga Transparan',   'text' => 'Informasi harga jelas tanpa biaya tersembunyi.'],
                ['icon' => 'fa-solid fa-ruler',        'title' => 'Ukuran Detail',      'text' => 'Dimensi lengkap agar pas dengan ruangan Anda.'],
            ],
            'instagram'   => 'https://www.instagram.com/username_kamu',
            'tiktok'      => 'https://www.tiktok.com/@username_kamu',
        ]);
    }
}
