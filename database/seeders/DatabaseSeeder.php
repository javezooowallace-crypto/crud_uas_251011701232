<?php

namespace Database\Seeders;

use App\Models\Perabot;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedPerabot();
    }

    private function seedUsers(): void
    {
        $users = [
            [
                'username' => 'javezoo',
                'name'     => 'Administrator',
                'password' => 'admin123', // otomatis di-hash oleh cast 'hashed'
                'role'     => 'admin',
            ],
            [
                'username' => 'udinn',
                'name'     => 'User Biasa',
                'password' => 'user123',
                'role'     => 'user',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }

    private function seedPerabot(): void
    {
        $perabot = [
            [
                'nama_perabot' => 'Sofa Minimalis 3 Dudukan',
                'bahan'        => 'Kayu Jati & Kain Linen',
                'ukuran'       => '200 x 85 x 80 cm',
                'harga'        => 3500000,
            ],
            [
                'nama_perabot' => 'Meja Makan Set 6 Kursi',
                'bahan'        => 'Kayu Mahoni',
                'ukuran'       => '160 x 90 x 75 cm',
                'harga'        => 4750000,
            ],
            [
                'nama_perabot' => 'Lemari Pakaian 3 Pintu',
                'bahan'        => 'Kayu MDF Laminasi',
                'ukuran'       => '150 x 55 x 200 cm',
                'harga'        => 2850000,
            ],
            [
                'nama_perabot' => 'Rak Buku Industrial',
                'bahan'        => 'Besi Hollow & Kayu Pinus',
                'ukuran'       => '80 x 30 x 180 cm',
                'harga'        => 1250000,
            ],
            [
                'nama_perabot' => 'Tempat Tidur Queen Size',
                'bahan'        => 'Kayu Jati',
                'ukuran'       => '160 x 200 cm',
                'harga'        => 5200000,
            ],
            [
                'nama_perabot' => 'Meja Kerja Lipat',
                'bahan'        => 'Kayu Pinus',
                'ukuran'       => '100 x 50 x 75 cm',
                'harga'        => 650000,
            ],
        ];

        foreach ($perabot as $item) {
            Perabot::updateOrCreate(
                ['nama_perabot' => $item['nama_perabot']],
                $item
            );
        }
    }
}
