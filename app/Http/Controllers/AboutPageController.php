<?php

namespace App\Http\Controllers;

use App\Models\AboutPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutPageController extends Controller
{
    public function edit()
    {
        $about = AboutPage::firstOrCreate(['id' => 1]);
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $about = AboutPage::firstOrCreate(['id' => 1]);

        $rules = [
            'hero_title'      => 'required|string|max:255',
            'hero_subtitle'   => 'required|string',
            'hero_image'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'story_title'     => 'required|string|max:255',
            'story_content'   => 'required|string',
            'story_image'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'why_title'       => 'required|string|max:255',
            'why_content'     => 'required|string',
            'vision_text'     => 'required|string',
            'mission_items'   => 'required|string',
            'cta_title'       => 'required|string|max:255',
            'cta_subtitle'    => 'required|string',
            'cta_button_text' => 'required|string|max:100',
            'cta_button_url'  => 'required|string|max:255',
        ];

        $messages = [
            'hero_image.uploaded'  => 'Gambar hero gagal diunggah. Pastikan ukuran file maksimal 2MB.',
            'hero_image.image'     => 'File background hero harus berupa gambar valid.',
            'hero_image.mimes'     => 'Format gambar hero harus JPEG, PNG, JPG, atau WEBP.',
            'hero_image.max'       => 'Ukuran gambar hero maksimal 2MB.',
            'story_image.uploaded' => 'Foto tim/perusahaan gagal diunggah. Pastikan ukuran file maksimal 2MB.',
            'story_image.image'    => 'File foto perusahaan harus berupa gambar valid.',
            'story_image.mimes'    => 'Format foto perusahaan harus JPEG, PNG, JPG, atau WEBP.',
            'story_image.max'      => 'Ukuran foto perusahaan maksimal 2MB.',
        ];

        $validated = $request->validate($rules, $messages);

        if ($request->hasFile('hero_image')) {
            if ($about->hero_image && Storage::disk('public')->exists($about->hero_image)) {
                Storage::disk('public')->delete($about->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')->store('about', 'public');
        }

        if ($request->hasFile('story_image')) {
            if ($about->story_image && Storage::disk('public')->exists($about->story_image)) {
                Storage::disk('public')->delete($about->story_image);
            }
            $validated['story_image'] = $request->file('story_image')->store('about', 'public');
        }

        $about->update($validated);

        return redirect()->route('admin.about.edit')->with('success', 'Halaman Tentang Kami berhasil diperbarui.');
    }
}