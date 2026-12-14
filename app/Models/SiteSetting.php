<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'about_title',
        'about_description',
        'address',
        'phone',
        'email',
        'whatsapp',
        'instagram',
        'facebook',
        'tiktok',
        'youtube',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'about_title' => 'Tentang RumahKu Perabot',
            'about_description' => 'RumahKu Perabot menyediakan perabot rumah berkualitas dengan harga transparan.',
        ]);
    }
}
