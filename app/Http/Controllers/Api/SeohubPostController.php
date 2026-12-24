<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeohubPostController extends Controller
{
    /**
     * Endpoint untuk tes koneksi dari SEOhub.
     */
    public function ping(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Koneksi SEOhub ke campus.web.id berhasil.',
            'site' => config('app.name'),
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Simpan atau perbarui artikel dari SEOhub.
     */
    public function storeOrUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'excerpt' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'category' => ['nullable', 'string', 'max:100'],
            'tags' => ['nullable'],
            'featured_image_url' => ['nullable', 'url', 'max:500'],
            'status' => ['nullable', 'in:draft,published,archived'],
            'remote_article_id' => ['nullable', 'integer'],
        ]);

        // Cari post lama jika sedang update (berdasarkan remote_article_id atau slug)
        $post = null;
        if (! empty($validated['remote_article_id'])) {
            $post = Post::find($validated['remote_article_id']);
        }

        $baseSlug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        if (! $post) {
            $post = Post::where('slug', $baseSlug)->first();
        }

        // Pastikan slug tetap unik
        $slug = $baseSlug;
        $slugExists = Post::where('slug', $slug)
            ->when($post, fn ($q) => $q->where('id', '!=', $post->id))
            ->exists();

        if ($slugExists) {
            $slug .= '-' . time();
        }

        // Cocokkan kategori berdasarkan nama atau slug
        $categoryId = $post?->category_id;
        if (! empty($validated['category'])) {
            $catSlug = Str::slug($validated['category']);
            $category = Category::where('slug', $catSlug)
                ->orWhere('name', $validated['category'])
                ->first();

            if ($category) {
                $categoryId = $category->id;
            }
        }

        // Format tags menjadi string pisah koma (sesuai PostController)
        $tags = null;
        if (isset($validated['tags'])) {
            $tags = is_array($validated['tags'])
                ? implode(', ', array_filter(array_map('trim', $validated['tags'])))
                : trim((string) $validated['tags']);
        }

        // Unduh & simpan featured image jika dikirim berupa URL
        $featuredImagePath = $post?->featured_image;
        if (! empty($validated['featured_image_url'])) {
            $downloadedPath = $this->downloadFeaturedImage($validated['featured_image_url']);
            if ($downloadedPath) {
                if ($post && $post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
                    Storage::disk('public')->delete($post->featured_image);
                }
                $featuredImagePath = $downloadedPath;
            }
        }

        // Hitung waktu baca (200 kata per menit)
        $wordCount = str_word_count(strip_tags($validated['content']));
        $readingTime = max(1, (int) ceil($wordCount / 200));

        $payload = [
            'user_id' => $post?->user_id ?? (int) config('services.seohub.default_user_id', 1),
            'category_id' => $categoryId,
            'title' => $validated['title'],
            'slug' => $slug,
            'featured_image' => $featuredImagePath,
            'content' => $validated['content'],
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 160),
            'meta_description' => isset($validated['meta_description'])
                ? Str::limit($validated['meta_description'], 160, '')
                : null,
            'tags' => $tags,
            'status' => $validated['status'] ?? 'published',
            'reading_time' => $readingTime,
        ];

        $isNew = ! $post;
        if ($post) {
            $post->update($payload);
        } else {
            $post = Post::create($payload);
        }

        return response()->json([
            'success' => true,
            'message' => $isNew ? 'Artikel berhasil dibuat.' : 'Artikel berhasil diperbarui.',
            'data' => [
                'remote_article_id' => $post->id,
                'slug' => $post->slug,
                'status' => $post->status,
                'url' => url('/artikel/' . $post->slug),
            ],
        ], $isNew ? 201 : 200);
    }

    /**
     * Hapus artikel permanen dari campus.web.id.
     */
    public function destroy(Post $post): JsonResponse
    {
        if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Artikel berhasil dihapus.',
        ]);
    }

    private function downloadFeaturedImage(string $url): ?string
    {
        try {
            $response = Http::timeout(15)->get($url);
            if (! $response->successful()) {
                return null;
            }

            $contentType = strtolower((string) $response->header('Content-Type'));
            $extension = match (true) {
                str_contains($contentType, 'png') => 'png',
                str_contains($contentType, 'webp') => 'webp',
                str_contains($contentType, 'gif') => 'gif',
                default => 'jpg',
            };

            $filename = 'thumbnails/' . md5($url . microtime(true)) . '.' . $extension;
            Storage::disk('public')->put($filename, $response->body());

            return $filename;
        } catch (\Throwable) {
            return null;
        }
    }
}