@extends('layouts.front')

@section('title', 'Artikel & Wawasan Digital | Campus Creative')
@section('meta_description', 'Kumpulan artikel terbaru, tips SEO, dan wawasan seputar teknologi website dari tim ahli Campus Creative Semarang.')

@push('styles')
<style>
    /* Hero Blog Section */
    .blog-hero {
        background-image:
            linear-gradient(rgba(15, 17, 21, 0.48), rgba(15, 17, 21, 0.48)),
            url("{{ asset('assets/img/tentang-bg.jpg') }}");
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        min-height: 528px;
        padding: 12rem 0 8rem 0;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-bottom: 4px solid var(--color-orange);
    }
    .blog-hero h1 {
        font-size: 4rem; 
        color: var(--color-white); 
        font-weight: 900; 
        letter-spacing: -1.5px;
        margin-bottom: 1.5rem;
    }
    .blog-hero p {
        font-size: 1.15rem;
        color: #cccccc;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Grid & Card Artikel */
    .blog-container {
        padding: 5rem 2rem;
        background-color: var(--color-white-off);
    }
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 2.5rem;
    }
    .blog-card {
        background-color: var(--color-white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.04);
        border: 1px solid #eaeaea;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .blog-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    }
    
    /* Gambar Thumbnail */
    .blog-img-wrapper {
        position: relative;
        height: 220px;
        background-color: #eee;
        overflow: hidden;
    }
    .blog-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .blog-card:hover .blog-img {
        transform: scale(1.05);
    }
    .category-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background-color: var(--color-orange);
        color: var(--color-white);
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    /* Konten Card */
    .blog-content {
        padding: 1.8rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .blog-meta {
        font-size: 0.85rem;
        color: var(--color-grey-light);
        margin-bottom: 0.8rem;
        display: flex;
        gap: 15px;
    }
    .blog-title {
        font-size: 1.3rem;
        color: var(--color-dark-grey);
        margin: 0 0 1rem 0;
        font-weight: 800;
        line-height: 1.4;
    }
    .blog-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }
    .blog-title a:hover {
        color: var(--color-orange);
    }
    .blog-excerpt {
    font-size: 0.95rem;
    color: var(--color-grey-light);
    line-height: 1.6;
    margin-bottom: 1.5rem;
    flex-grow: 1;
    display: -webkit-box;
    line-clamp: 3; /* Maksimal 3 baris */
    -webkit-box-orient: vertical;
    overflow: hidden;
    }
    .blog-footer {
        border-top: 1px solid #eee;
        padding-top: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9rem;
    }
    .read-more {
        color: var(--color-orange);
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: gap 0.2s;
    }
    .blog-card:hover .read-more {
        gap: 10px; /* Efek panah bergeser saat di-hover */
    }
/* Paginasi (Selaras dengan Tema Campus Creative) */
    .pagination-wrapper {
        margin-top: 4rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }
    .cc-pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .cc-page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 42px;
        height: 42px;
        padding: 0 14px;
        border-radius: 10px;
        background-color: var(--color-white);
        border: 1px solid #e2e8f0;
        color: var(--color-dark-grey);
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 2px 6px rgba(15, 17, 21, 0.03);
    }
    .cc-page-link:hover {
        border-color: var(--color-orange);
        color: var(--color-orange);
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(255, 107, 0, 0.12);
    }
    .cc-page-item.active .cc-page-link {
        background-color: var(--color-orange);
        border-color: var(--color-orange);
        color: var(--color-white);
        box-shadow: 0 8px 20px rgba(255, 107, 0, 0.25);
        pointer-events: none;
    }
    .cc-page-item.disabled .cc-page-link {
        background-color: var(--color-white-off);
        border-color: #eaeaea;
        color: var(--color-grey-light);
        cursor: not-allowed;
        pointer-events: none;
        box-shadow: none;
    }
    .pagination-info {
        font-size: 0.85rem;
        color: var(--color-grey-text);
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .blog-hero { padding: 4rem 1.5rem; }
        .blog-hero h1 { font-size: 2.2rem; }
        .blog-container { padding: 3rem 1.5rem; }
        .cc-page-link {
            min-width: 38px;
            height: 38px;
            padding: 0 11px;
            font-size: 0.85rem;
        }
    }
    @media (max-width: 768px) {
        .blog-hero { padding: 4rem 1.5rem; }
        .blog-hero h1 { font-size: 2.2rem; }
        .blog-container { padding: 3rem 1.5rem; }
        .cc-page-link {
            min-width: 38px;
            height: 38px;
            padding: 0 11px;
            font-size: 0.85rem;
        }
    }
</style>
@endpush

@section('content')
    <section class="blog-hero">
        <div class="container">
            <h1>Artikel & Wawasan</h1>
            <p>Eksplorasi strategi digital, tips teknis, dan pembaruan terbaru dari industri teknologi untuk mendukung pertumbuhan bisnis Anda.</p>
        </div>
    </section>

    <section class="blog-container">
        <div class="container">
            <div class="blog-grid">
                @forelse($posts as $post)
                    @php
                        $wordCount = str_word_count(strip_tags($post->content ?? ''));
                        $readMinutes = max(1, ceil($wordCount / 200));
                        $thumbUrl = $post->featured_image
                            ? asset('storage/' . $post->featured_image)
                            : asset('assets/img/tentang-bg.jpg');
                        $rawExcerpt = $post->excerpt ?: strip_tags($post->content);
                        $excerptText = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $rawExcerpt)), 110);
                    @endphp

                    <article class="blog-card">
                        <div class="blog-img-wrapper">
                            <a href="{{ route('front.blog.show', $post->slug) }}">
                                <img src="{{ $thumbUrl }}" alt="{{ $post->title }}" class="blog-img"
                                    data-fallback="{{ asset('assets/img/dumb.jpg') }}"onerror="this.onerror=null;this.src=this.dataset.fallback;">
                            </a>
                            @if($post->category)
                                <span class="category-badge">{{ $post->category->name }}</span>
                            @endif
                        </div>

                        <div class="blog-content">
                            <div class="blog-meta">
                                <span>📅 {{ $post->created_at->translatedFormat('d M Y') }}</span>
                                <span>⏱️ {{ $readMinutes }} min read</span>
                            </div>

                            <h2 class="blog-title">
                                <a href="{{ route('front.blog.show', $post->slug) }}">{{ $post->title }}</a>
                            </h2>

                            <p class="blog-excerpt">{{ $excerptText }}</p>

                            <div class="blog-footer">
                                <span>✍️ {{ $post->author->name ?? 'Tim Campus' }}</span>
                                <a href="{{ route('front.blog.show', $post->slug) }}" class="read-more">Baca Selengkapnya &rarr;</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 1rem; color: #666;">
                        <h3>Belum ada artikel yang diterbitkan.</h3>
                        <p>Nantikan wawasan dan artikel menarik dari tim kami segera.</p>
                    </div>
                @endforelse
            </div>
            @if ($posts->hasPages())
                <div class="pagination-wrapper">
                    <nav aria-label="Navigasi Halaman Artikel">
                        <ul class="cc-pagination">
                            {{-- Tombol Sebelumnya --}}
                            @if ($posts->onFirstPage())
                                <li class="cc-page-item disabled" aria-disabled="true">
                                    <span class="cc-page-link">&larr; Sebelumnya</span>
                                </li>
                            @else
                                <li class="cc-page-item">
                                    <a class="cc-page-link" href="{{ $posts->previousPageUrl() }}" rel="prev">&larr; Sebelumnya</a>
                                </li>
                            @endif

                            {{-- Nomor Halaman --}}
                            @php
                                $start = max(1, $posts->currentPage() - 2);
                                $end = min($posts->lastPage(), $posts->currentPage() + 2);
                            @endphp

                            @if ($start > 1)
                                <li class="cc-page-item">
                                    <a class="cc-page-link" href="{{ $posts->url(1) }}">1</a>
                                </li>
                                @if ($start > 2)
                                    <li class="cc-page-item disabled"><span class="cc-page-link">...</span></li>
                                @endif
                            @endif

                            @for ($page = $start; $page <= $end; $page++)
                                @if ($page == $posts->currentPage())
                                    <li class="cc-page-item active" aria-current="page">
                                        <span class="cc-page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="cc-page-item">
                                        <a class="cc-page-link" href="{{ $posts->url($page) }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endfor

                            @if ($end < $posts->lastPage())
                                @if ($end < $posts->lastPage() - 1)
                                    <li class="cc-page-item disabled"><span class="cc-page-link">...</span></li>
                                @endif
                                <li class="cc-page-item">
                                    <a class="cc-page-link" href="{{ $posts->url($posts->lastPage()) }}">{{ $posts->lastPage() }}</a>
                                </li>
                            @endif

                            {{-- Tombol Selanjutnya --}}
                            @if ($posts->hasMorePages())
                                <li class="cc-page-item">
                                    <a class="cc-page-link" href="{{ $posts->nextPageUrl() }}" rel="next">Selanjutnya &rarr;</a>
                                </li>
                            @else
                                <li class="cc-page-item disabled" aria-disabled="true">
                                    <span class="cc-page-link">Selanjutnya &rarr;</span>
                                </li>
                            @endif
                        </ul>
                    </nav>

                    <div class="pagination-info">
                        Menampilkan {{ $posts->firstItem() }}–{{ $posts->lastItem() }} dari {{ $posts->total() }} artikel
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection