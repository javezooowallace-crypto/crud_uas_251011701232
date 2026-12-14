<?php

namespace Database\Seeders;

use App\Models\Perabot;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrator',
            'username' => 'Javezoo@example.com',
            'password' => 'admin123',   // otomatis di-hash oleh cast 'hashed'
        ]);

        $data = [
            ['Sofa Minimalis 3 Dudukan', 'Kayu Jati & Kain Linen',   '200 x 85 x 80 cm',  3500000],
            ['Meja Makan Set 6 Kursi',   'Kayu Mahoni',              '160 x 90 x 75 cm',  4750000],
            ['Lemari Pakaian 3 Pintu',   'Kayu MDF Laminasi',        '150 x 55 x 200 cm', 2850000],
            ['Rak Buku Industrial',      'Besi Hollow & Kayu Pinus', '80 x 30 x 180 cm',  1250000],
            ['Tempat Tidur Queen Size',  'Kayu Jati',                '160 x 200 cm',      5200000],
            ['Meja Kerja Lipat',         'Kayu Pinus',               '100 x 50 x 75 cm',   650000],
        ];

        foreach ($data as [$nama, $bahan, $ukuran, $harga]) {
            Perabot::create([
                'nama_perabot' => $nama,
                'bahan'        => $bahan,
                'ukuran'       => $ukuran,
                'harga'        => $harga,
            ]);
        }
    }
}
