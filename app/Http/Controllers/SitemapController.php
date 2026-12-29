<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('sitemap_xml', now()->addHours(6), function () {
            $urls = [];

            // 1. Halaman Statis Utama
            $staticPages = [
                [
                    'loc'        => route('home'),
                    'lastmod'    => now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority'   => '1.0',
                ],
                [
                    'loc'        => route('front.about'),
                    'lastmod'    => now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority'   => '0.8',
                ],
                [
                    'loc'        => route('front.porto'),
                    'lastmod'    => now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority'   => '0.8',
                ],
                [
                    'loc'        => route('front.blog.index'),
                    'lastmod'    => now()->toAtomString(),
                    'changefreq' => 'daily',
                    'priority'   => '0.9',
                ],
            ];

            foreach ($staticPages as $page) {
                $urls[] = $page;
            }

            // 2. Artikel Publik (published, tidak no_index, dan tidak canonical ke URL luar)
            $posts = Post::query()
                ->where('status', 'published')
                ->where('no_index', false)
                ->orderByDesc('updated_at')
                ->get();

            foreach ($posts as $post) {
                $defaultUrl = route('front.blog.show', $post->slug);

                // Jika canonical_url diisi dan berbeda dari URL artikel ini, lewati agar tidak konflik
                if (!empty($post->canonical_url) && rtrim($post->canonical_url, '/') !== rtrim($defaultUrl, '/')) {
                    continue;
                }

                $urls[] = [
                    'loc'        => $defaultUrl,
                    'lastmod'    => optional($post->updated_at ?? $post->created_at)->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority'   => '0.7',
                ];
            }

            return $this->buildXml($urls);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    private function buildXml(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "    <url>\n";
            $xml .= '        <loc>' . htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            if (!empty($url['lastmod'])) {
                $xml .= '        <lastmod>' . $url['lastmod'] . "</lastmod>\n";
            }
            if (!empty($url['changefreq'])) {
                $xml .= '        <changefreq>' . $url['changefreq'] . "</changefreq>\n";
            }
            if (!empty($url['priority'])) {
                $xml .= '        <priority>' . $url['priority'] . "</priority>\n";
            }
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }
}