<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', ['setting' => SiteSetting::current()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'about_title'       => 'required|string|max:100',
            'about_description' => 'nullable|string|max:2000',
            'address'           => 'nullable|string|max:255',
            'phone'             => 'nullable|string|max:30',
            'email'             => 'nullable|email|max:100',
            'whatsapp'          => 'nullable|regex:/^[0-9]{8,15}$/',
            'instagram'         => 'nullable|url|max:255',
            'facebook'          => 'nullable|url|max:255',
            'tiktok'            => 'nullable|url|max:255',
            'youtube'           => 'nullable|url|max:255',
        ]);

        SiteSetting::current()->update($data);

        return back()->with('success', 'Bagian Tentang berhasil diperbarui.');
    }
}
