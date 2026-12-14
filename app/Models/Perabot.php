<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perabot extends Model
{
    protected $table = 'perabots';
    protected $primaryKey = 'id_perabot';

    protected $fillable = [
        'gambar',
        'nama_perabot',
        'bahan',
        'ukuran',
        'harga',
    ];

    /** Kode tampilan, contoh: PRB-001 */
    public function getKodeAttribute(): string
    {
        return 'PRB-' . str_pad($this->id_perabot, 3, '0', STR_PAD_LEFT);
    }

    /** URL gambar (fallback ke placeholder bila belum ada gambar) */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path('images/perabot/' . $this->gambar))) {
            return asset('images/perabot/' . $this->gambar);
        }

        return asset('images/placeholder.svg'); // sesuaikan dengan placeholder yang sudah kamu pakai
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
