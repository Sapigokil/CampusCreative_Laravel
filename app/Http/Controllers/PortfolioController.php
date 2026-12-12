<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::orderBy('order_position', 'asc')->get();
        return view('admin.beranda.portfolio.index', compact('portfolios'));
    }

    public function create()
    {
        $portfolio = new Portfolio();
        $services = Service::where('is_active', true)->orderBy('order_position', 'asc')->get();

        return view('admin.beranda.portfolio.form', compact('portfolio', 'services'));
    }

    public function store(Request $request)
    {
        $allowedCategories = Service::where('is_active', true)->pluck('title')->push('Lainnya')->toArray();

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => ['required', 'string', Rule::in($allowedCategories)],
            'media_type'     => 'required|in:image,video',
            'image'          => 'required_if:media_type,image|nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'link'           => 'nullable|url|max:255',
            'video_link'     => 'required_if:media_type,video|nullable|url|max:255',
            'order_position' => 'required|integer|min:1',
            'is_active'      => 'required|boolean',
        ], [
            'image.required_if'      => 'Gambar wajib diunggah jika memilih tipe Upload Gambar.',
            'video_link.required_if' => 'Link video wajib diisi jika memilih tipe Link Video.',
            'video_link.url'         => 'Format link video tidak valid (harus diawali https://).',
        ]);

        $data = [
            'title'          => $validated['title'],
            'category'       => $validated['category'],
            'order_position' => $validated['order_position'],
            'is_active'      => $validated['is_active'],
        ];

        if ($validated['media_type'] === 'video') {
            $thumbnailUrl = $this->extractVideoThumbnail($validated['video_link']);
            if (!$thumbnailUrl) {
                return back()->withInput()->withErrors([
                    'video_link' => 'Link video harus berasal dari Google Drive atau YouTube agar thumbnail dapat dibuat otomatis.'
                ]);
            }
            $data['image'] = $thumbnailUrl;
            $data['link']  = $validated['video_link'];
        } else {
            $data['image'] = $request->file('image')->store('beranda/portfolio', 'public');
            $data['link']  = $validated['link'] ?? null;
        }

        Portfolio::create($data);

        return redirect()->route('admin.beranda.portfolios.index')->with('success', 'Karya/Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio)
    {
        $services = Service::where('is_active', true)->orderBy('order_position', 'asc')->get();
        return view('admin.beranda.portfolio.form', compact('portfolio', 'services'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $allowedCategories = Service::where('is_active', true)->pluck('title')->push('Lainnya')->toArray();
        if ($portfolio->category && !in_array($portfolio->category, $allowedCategories)) {
            $allowedCategories[] = $portfolio->category;
        }

        $isCurrentlyVideo = Str::startsWith($portfolio->image, ['http://', 'https://']);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'category'       => ['required', 'string', Rule::in($allowedCategories)],
            'media_type'     => 'required|in:image,video',
            'image'          => ($request->media_type === 'image' && $isCurrentlyVideo ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,webp|max:2048',
            'link'           => 'nullable|url|max:255',
            'video_link'     => 'required_if:media_type,video|nullable|url|max:255',
            'order_position' => 'required|integer|min:1',
            'is_active'      => 'required|boolean',
        ], [
            'image.required'         => 'Silakan unggah file gambar karena Anda beralih dari mode Video ke Gambar.',
            'video_link.required_if' => 'Link video wajib diisi jika memilih tipe Link Video.',
        ]);

        $data = [
            'title'          => $validated['title'],
            'category'       => $validated['category'],
            'order_position' => $validated['order_position'],
            'is_active'      => $validated['is_active'],
        ];

        if ($validated['media_type'] === 'video') {
            $thumbnailUrl = $this->extractVideoThumbnail($validated['video_link']);
            if (!$thumbnailUrl) {
                return back()->withInput()->withErrors([
                    'video_link' => 'Link video harus berasal dari Google Drive atau YouTube agar thumbnail dapat dibuat otomatis.'
                ]);
            }

            // Hapus file gambar lama di storage jika sebelumnya memakai mode Upload Gambar
            if ($portfolio->image && !Str::startsWith($portfolio->image, ['http://', 'https://']) && Storage::disk('public')->exists($portfolio->image)) {
                Storage::disk('public')->delete($portfolio->image);
            }

            $data['image'] = $thumbnailUrl;
            $data['link']  = $validated['video_link'];
        } else {
            if ($request->hasFile('image')) {
                if ($portfolio->image && !Str::startsWith($portfolio->image, ['http://', 'https://']) && Storage::disk('public')->exists($portfolio->image)) {
                    Storage::disk('public')->delete($portfolio->image);
                }
                $data['image'] = $request->file('image')->store('beranda/portfolio', 'public');
            }
            $data['link'] = $validated['link'] ?? null;
        }

        $portfolio->update($data);

        return redirect()->route('admin.beranda.portfolios.index')->with('success', 'Karya/Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->image && !Str::startsWith($portfolio->image, ['http://', 'https://']) && Storage::disk('public')->exists($portfolio->image)) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()->route('admin.beranda.portfolios.index')->with('success', 'Karya/Portofolio berhasil dihapus.');
    }

    /**
     * Ekstrak URL thumbnail otomatis dari link Google Drive atau YouTube
     */
    private function extractVideoThumbnail(?string $url): ?string
    {
        if (!$url) return null;

        // 1. Cek Google Drive (/file/d/ID/ atau ?id=ID)
        if (preg_match('/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://drive.google.com/thumbnail?id={$matches[1]}&sz=w1000";
        }

        // 2. Cek YouTube (youtube.com/watch?v=ID, youtu.be/ID, youtube.com/shorts/ID)
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return "https://img.youtube.com/vi/{$matches[1]}/hqdefault.jpg";
        }

        return null;
    }
}