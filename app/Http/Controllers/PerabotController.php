<?php

namespace App\Http\Controllers;

use App\Models\Perabot;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PerabotController extends Controller
{
    /** Foto disimpan di public/images/perabot supaya ikut ter-commit */
    private const FOLDER = 'images/perabot';

    // ---------------- CRUD ----------------

    public function index(): View
    {
        $perabots = Perabot::latest('id_perabot')->get();

        return view('admin.perabot.index', compact('perabots'));
    }

    public function create(): View
    {
        return view('admin.perabot.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, isCreate: true);
        $data['gambar'] = $this->simpanGambar($request);

        Perabot::create($data);

        return $this->kembali('Data perabot berhasil ditambahkan.');
    }

    public function edit(Perabot $perabot): View
    {
        return view('admin.perabot.edit', compact('perabot'));
    }

    public function update(Request $request, Perabot $perabot): RedirectResponse
    {
        $data = $this->validated($request, isCreate: false);
        $gambarLama = $perabot->gambar;

        // Gambar lama hanya diganti kalau ada upload baru
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request);
        }

        $perabot->update($data);

        // Hapus file lama setelah data berhasil diperbarui
        if (isset($data['gambar'])) {
            $this->hapusGambar($gambarLama);
        }

        return $this->kembali('Data perabot berhasil diperbarui.');
    }

    public function destroy(Perabot $perabot): RedirectResponse
    {
        $this->hapusGambar($perabot->gambar);
        $perabot->delete();

        return $this->kembali('Data perabot berhasil dihapus.');
    }

    public function exportPdf(): Response
    {
        return Pdf::loadView('admin.perabot.pdf', [
            'perabots' => Perabot::orderBy('id_perabot')->get(),
            'tanggal'  => now()->format('d-m-Y H:i'),
        ])
            ->setPaper('a4', 'landscape')
            ->download('laporan-data-perabot.pdf');
    }

    // ---------------- Helper ----------------

    private function kembali(string $pesan): RedirectResponse
    {
        return redirect()->route('admin.perabot.index')->with('success', $pesan);
    }

    /** Simpan foto ke public/images/perabot, kembalikan NAMA FILE saja */
    private function simpanGambar(Request $request): string
    {
        $file = $request->file('gambar');
        $nama = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path(self::FOLDER), $nama);

        return $nama;
    }

    /** Hapus foto lama (basename supaya data lama "perabot/xxx.jpg" tetap aman) */
    private function hapusGambar(?string $nama): void
    {
        if (! $nama) {
            return;
        }

        $path = public_path(self::FOLDER . '/' . basename($nama));

        if (is_file($path)) {
            unlink($path);
        }
    }

    // ---------------- Validasi ----------------

    private function validated(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'nama_perabot' => ['required', 'string', 'max:100'],
            'bahan'        => ['required', 'string', 'max:100'],
            'ukuran'       => ['required', 'string', 'max:50'],
            'harga'        => ['required', 'integer', 'min:0', 'max:999999999'],
            'gambar'       => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'required'   => ':attribute wajib diisi.',
            'string'     => ':attribute harus berupa teks.',
            'max'        => ':attribute terlalu panjang / terlalu besar (maks. :max).',
            'integer'    => ':attribute harus berupa angka bulat.',
            'min'        => ':attribute tidak boleh kurang dari :min.',
            'image'      => ':attribute harus berupa file gambar.',
            'mimes'      => ':attribute harus berformat JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
