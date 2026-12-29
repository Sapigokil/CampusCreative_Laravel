<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['author', 'category'])->orderBy('created_at', 'desc')->get();
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|max:255',
            'meta_title'       => 'nullable|string|max:255',
            'content'          => 'required',
            'excerpt'          => 'nullable|string',
            'meta_description' => 'nullable|string|max:160',
            'canonical_url'    => 'nullable|url|max:255',
            'category_id'      => 'nullable|exists:categories,id',
            'tags'             => 'nullable|string',
            'featured_image'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'og_image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'no_index'         => 'nullable|boolean',
        ]);

        // Menghitung Waktu Baca (rata-rata 200 kata per menit)
        $wordCount = str_word_count(strip_tags((string) $request->input('content')));
        $readingTime = max(1, (int) ceil($wordCount / 200));

        // Handle Featured Image (Thumbnail Utama)
        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $request->file('featured_image')->store('thumbnails', 'public');
        }

        // Handle OG Image (Gambar khusus share/SEO)
        $ogImagePath = null;
        if ($request->hasFile('og_image')) {
            $ogImagePath = $request->file('og_image')->store('og-images', 'public');
        }

        $status = $request->input('action') === 'draft' ? 'draft' : 'published';

        $post = Post::create([
            'user_id'          => Auth::id(),
            'category_id'      => $request->category_id,
            'title'            => $request->title,
            'meta_title'       => $request->filled('meta_title') ? trim($request->meta_title) : null,
            'slug'             => $request->slug ? Str::slug($request->slug) : Str::slug($request->title) . '-' . time(),
            'featured_image'   => $featuredImagePath,
            'og_image'         => $ogImagePath,
            'content'          => $request->input('content'),
            'excerpt'          => $request->excerpt,
            'meta_description' => $request->meta_description,
            'canonical_url'    => $request->filled('canonical_url') ? trim($request->canonical_url) : null,
            'tags'             => $request->tags,
            'status'           => $status,
            'no_index'         => $request->boolean('no_index'),
            'reading_time'     => $readingTime,
        ]);

        Cache::forget('sitemap_xml');

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil disimpan!');
    }

    // Fungsi pendukung Upload Summernote & Media Library (Sama seperti sebelumnya)
    public function listImages()
    {
        $files = Storage::disk('public')->files('uploads');
        $images = array_map(fn($file) => ['url' => asset('storage/' . $file), 'name' => basename($file)], $files);
        return response()->json($images);
    }

    public function uploadImage(Request $request)
    {
        $validator = Validator::make($request->all(), ['upload' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120']);
        if ($validator->fails()) return response()->json(['error' => ['message' => $validator->errors()->first()]], 422);

        $file = $request->file('upload');
        $filename = md5_file($file->getRealPath()) . '.' . $file->getClientOriginalExtension();
        $path = 'uploads/' . $filename;
        if (!Storage::disk('public')->exists($path)) $file->storeAs('uploads', $filename, 'public');

        return response()->json(['url' => asset('storage/' . $path)]);
    }

    // fungsi edit
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'meta_title'       => 'nullable|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:posts,slug,' . $post->id,
            'content'          => 'nullable|string',
            'excerpt'          => 'nullable|string',
            'meta_description' => 'nullable|string|max:160',
            'canonical_url'    => 'nullable|url|max:255',
            'category_id'      => 'nullable|exists:categories,id',
            'tags'             => 'nullable|string',
            'featured_image'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'og_image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'no_index'         => 'nullable|boolean',
        ]);

        // Generate slug otomatis jika dikosongkan
        $slug = $request->filled('slug')
            ? Str::slug($request->slug)
            : Str::slug($request->title);

        // Pastikan slug tetap unik jika berubah
        if ($slug !== $post->slug && Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
            $slug .= '-' . time();
        }

        // Tentukan status berdasarkan tombol yang diklik
        $status = $request->action === 'publish' ? 'published' : 'draft';

        // Handle upload gambar baru (hapus gambar lama jika diganti)
        $featuredImagePath = $post->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $featuredImagePath = $request->file('featured_image')->store('thumbnails', 'public');
        }

        // Handle upload OG Image baru (hapus gambar lama jika diganti)
        $ogImagePath = $post->og_image;
        if ($request->hasFile('og_image')) {
            if ($post->og_image && Storage::disk('public')->exists($post->og_image)) {
                Storage::disk('public')->delete($post->og_image);
            }
            $ogImagePath = $request->file('og_image')->store('og-images', 'public');
        }

        $content = $request->input('content');
        $wordCount = str_word_count(strip_tags((string) $content));
        $readingTime = max(1, (int) ceil($wordCount / 200));

        $post->update([
            'title'            => $request->title,
            'meta_title'       => $request->filled('meta_title') ? trim($request->meta_title) : null,
            'slug'             => $slug,
            'content'          => $content,
            'excerpt'          => $request->excerpt,
            'meta_description' => $request->meta_description,
            'canonical_url'    => $request->filled('canonical_url') ? trim($request->canonical_url) : null,
            'category_id'      => $request->category_id,
            'tags'             => $request->tags,
            'featured_image'   => $featuredImagePath,
            'og_image'         => $ogImagePath,
            'status'           => $status,
            'no_index'         => $request->boolean('no_index'),
            'reading_time'     => $readingTime,
        ]);

        Cache::forget('sitemap_xml');

        return redirect()->route('admin.posts.edit', $post->id)
            ->with('success', 'Artikel berhasil diperbarui!')
            ->with('post_status', $status)
            ->with('post_url', url('/artikel/' . $post->slug));
    }

    // Fungsi Arsip Artikel
    public function archive(Post $post)
    {
        $post->update([
            'status' => 'archived',
        ]);

        Cache::forget('sitemap_xml');

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil diarsipkan!');
    }

    // Fungsi Terbitkan Kembali Artikel yang Diarsipkan
    public function publish(Post $post)
    {
        $post->update([
            'status' => 'published',
        ]);

        Cache::forget('sitemap_xml');

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil diterbitkan kembali!');
    }

    // Fungsi Hapus Artikel Permanen
    public function destroy(Post $post)
    {
        // Hapus file featured image dari storage jika ada
        if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
            Storage::disk('public')->delete($post->featured_image);
        }

        // Hapus file og image dari storage jika ada
        if ($post->og_image && Storage::disk('public')->exists($post->og_image)) {
            Storage::disk('public')->delete($post->og_image);
        }

        $post->delete();

        Cache::forget('sitemap_xml');

        return redirect()->route('admin.posts.index')
            ->with('success', 'Artikel berhasil dihapus permanen!');
    }
}