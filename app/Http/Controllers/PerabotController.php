<?php

namespace App\Http\Controllers;

use App\Models\Perabot;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PerabotController extends Controller
{
    private const DISK = 'public';
    private const FOLDER = 'perabot';

    /** Read: daftar data (DataTables) */
    public function index(): View
    {
        $perabots = Perabot::latest('id_perabot')->get();

        return view('admin.perabot.index', compact('perabots'));
    }

    /** Create: form tambah */
    public function create(): View
    {
        return view('admin.perabot.create');
    }

    /** Create: simpan data */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, isCreate: true);
        $data['gambar'] = $this->simpanGambar($request);

        Perabot::create($data);

        return $this->kembali('Data perabot berhasil ditambahkan.');
    }

    /** Update: form edit */
    public function edit(Perabot $perabot): View
    {
        return view('admin.perabot.edit', compact('perabot'));
    }

    /** Update: simpan perubahan */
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

    /** Delete */
    public function destroy(Perabot $perabot): RedirectResponse
    {
        $this->hapusGambar($perabot->gambar);
        $perabot->delete();

        return $this->kembali('Data perabot berhasil dihapus.');
    }

    /** Export laporan PDF */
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

    private function simpanGambar(Request $request): string
    {
        return $request->file('gambar')->store(self::FOLDER, self::DISK);
    }

    private function hapusGambar(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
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
