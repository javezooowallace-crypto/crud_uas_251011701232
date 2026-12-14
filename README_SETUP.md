# UAS Rekayasa Web - Data Perabot Rumah Tangga (NIM berakhiran 2)

Kolom wajib: ID Perabot, Gambar, Nama Perabot, Bahan, Ukuran, Harga.

## Langkah Setup (Laragon / XAMPP)

1. Buat project baru (ganti `nim` dengan NIM Anda):
   ```
   composer create-project laravel/laravel crud_uas_nim "^12.0"
   cd crud_uas_nim
   ```
2. Install paket PDF:
   ```
   composer require barryvdh/laravel-dompdf
   ```
3. **Salin semua folder dari ZIP ini** (app, database, public, resources, routes)
   ke dalam folder project, pilih *Replace/Overwrite* jika ditanya.
4. Buka `.env`, ubah isinya sesuai file `.env.contoh`
   (nama database: `db_uas_nim` -> ganti dengan NIM Anda).
5. Buat database kosong `db_uas_nim` lewat phpMyAdmin.
6. Jalankan:
   ```
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```
7. Buka http://127.0.0.1:8000

## Akun Login
- Username: `admin`
- Password: `admin123`

## Fitur
- Frontend publik (tanpa login): hero, statistik, katalog kartu, pencarian, pagination, modal detail.
- Backend (wajib login): Dashboard, CRUD Perabot (DataTables), validasi input, upload gambar.
- Export PDF laporan data (tombol "Export PDF").
- Login memakai tabel `users` dengan kolom `username` dan `password`.
- Tanpa Filament/Livewire/Jetstream/Breeze/Nova/Voyager.

## Checklist Pengumpulan (sesuai file KETENTUAN)
- [ ] Push ke GitHub (repo PUBLIC)
- [ ] Deploy online (cantumkan username & password login)
- [ ] 1 file PDF: Nama, NIM, Kelas, Judul Project, Link GitHub, Link Deploy, Screenshot tiap halaman
- [ ] Nama file: UAS_RekayasaWeb_NIM_Nama.pdf
- [ ] Kirim ke afif@unpam.ac.id, subject: UAS Rekayasa Web - Kode Kelas

## Catatan
- Upload gambar dibatasi JPG/PNG maks 2 MB (agar tampil di PDF).
- Jika gambar tidak muncul: jalankan ulang `php artisan storage:link`.
