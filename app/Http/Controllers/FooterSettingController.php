<?php

namespace App\Http\Controllers;

use App\Models\FooterSetting;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterSettingController extends Controller
{
    public function edit()
    {
        $footer = FooterSetting::firstOrCreate([], [
            'description'    => 'Agensi kreatif dan manajemen media sosial di Semarang. Kami berfokus pada visual yang berkarakter, konten yang relevan, dan strategi terukur untuk membantu brand Anda tumbuh secara digital.',
            'address'        => "Jl. Tamansari Hill Residen. Blok B01,\nKel. Mangunharjo, Kec. Tembalang,\nSemarang, Jawa Tengah",
            'phone'          => '+62 816 282 136',
            'email'          => 'halo@campus.web.id',
            'whatsapp_url'   => 'https://wa.me/62816282136',
            'copyright_text' => '© ' . date('Y') . ' Campus Creative - Agensi Industri Kreatif & Media Sosial Semarang. All Rights Reserved.',
        ]);

        return view('admin.settings.footer', compact('footer'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'description'    => 'nullable|string|max:1000',
            'address'        => 'nullable|string|max:500',
            'phone'          => 'nullable|string|max:50',
            'email'          => 'nullable|email|max:255',
            'whatsapp_url'   => 'nullable|url|max:255',
            'instagram_url'  => 'nullable|url|max:255',
            'tiktok_url'     => 'nullable|url|max:255',
            'youtube_url'    => 'nullable|url|max:255',
            'linkedin_url'   => 'nullable|url|max:255',
            'copyright_text' => 'nullable|string|max:255',
        ]);

        $footer = FooterSetting::firstOrCreate([]);
        $footer->update($validated);

        return redirect()->route('admin.settings.footer.edit')
            ->with('success', 'Pengaturan footer berhasil diperbarui.');
    }
}