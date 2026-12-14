<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function edit(): View
    {
        return view('admin.about.edit', ['about' => About::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'            => ['required', 'string', 'max:100'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'features'         => ['required', 'array', 'size:3'],
            'features.*.icon'  => ['required', 'string', 'max:80'],
            'features.*.title' => ['required', 'string', 'max:60'],
            'features.*.text'  => ['required', 'string', 'max:200'],
            'instagram'        => ['nullable', 'url', 'max:255'],
            'tiktok'           => ['nullable', 'url', 'max:255'],
        ], [
            'required' => ':attribute wajib diisi.',
            'url'      => ':attribute harus berupa link valid (diawali https://).',
            'max'      => ':attribute terlalu panjang (maks. :max karakter).',
            'size'     => 'Harus ada tepat :size kartu keunggulan.',
        ]);

        About::current()->update($data);

        return redirect()->route('admin.about.edit')
            ->with('success', 'Bagian Tentang berhasil diperbarui.');
    }
}
