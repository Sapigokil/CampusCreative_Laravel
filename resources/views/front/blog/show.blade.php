@extends('layouts.front')

@section('title', $post->title . ' | Campus Creative')
@section('meta_description', $post->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 155))

@push('styles')
<style>
    .article-detail-wrapper { background-color: var(--color-white); padding: 1rem 1.5rem 6rem 1.5rem; }
    .article-container { max-width: 820px; margin: 0 auto; }
    .article-breadcrumb { font-size: 0.9rem; color: #666; margin-bottom: 1.5rem; }
    .article-breadcrumb a { color: var(--color-orange); text-decoration: none; font-weight: 600; }
    .article-cat-pill { display: inline-block; background: var(--color-orange); color: #fff; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; padding: 5px 12px; border-radius: 4px; margin-bottom: 1rem; }
    .article-main-title { font-size: 2.6rem; font-weight: 900; color: var(--color-dark-grey); line-height: 1.25; margin-bottom: 1.25rem; }
    .article-meta-bar { display: flex; flex-wrap: wrap; gap: 18px; font-size: 0.92rem; color: #64748b; padding-bottom: 1.5rem; border-bottom: 1px solid #e2e8f0; margin-bottom: 2rem; }
    .article-featured-img { width: 100%; max-height: 460px; object-fit: cover; border-radius: 14px; margin-bottom: 2.5rem; border: 1px solid #e2e8f0; }

    /* Styling Konten Hasil Summernote */
    .article-body { font-size: 1.12rem; line-height: 1.85; color: #334155; }
    .article-body h2, .article-body h3 { color: var(--color-dark-grey); font-weight: 800; margin: 2rem 0 1rem 0; }
    .article-body p { margin-bottom: 1.4rem; }
    .article-body ul, .article-body ol { margin: 0 0 1.4rem 1.5rem; }
    .article-body img { max-width: 100%; height: auto; border-radius: 8px; margin: 1.2rem 0; }
    .article-body img.note-float-center { display: block; margin-left: auto; margin-right: auto; float: none; }
    .article-body table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; }
    .article-body table th, .article-body table td { border: 1px solid #cbd5e1; padding: 10px 14px; }

    .article-tags { margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .tag-chip { background: #f1f5f9; color: #475569; padding: 5px 12px; border-radius: 999px; font-size: 0.82rem; font-weight: 600; }

    @media (max-width: 768px) {
        .article-detail-wrapper { padding: 7rem 1.25rem 4rem 1.25rem; }
        .article-main-title { font-size: 1.9rem; }
    }
</style>
@endpush

@section('content')
@php
    $wordCount = str_word_count(strip_tags($post->content ?? ''));
    $readMinutes = max(1, ceil($wordCount / 200));
    $tags = !empty($post->tags) ? array_filter(array_map('trim', explode(',', $post->tags))) : [];
@endphp

<article class="article-detail-wrapper">
    <div class="article-container">
        <nav class="article-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo;
            <a href="{{ route('front.blog.index') }}">Artikel</a> &rsaquo;
            <span>{{ \Illuminate\Support\Str::limit($post->title, 40) }}</span>
        </nav>

        @if($post->category)
            <span class="article-cat-pill">{{ $post->category->name }}</span>
        @endif

        <h1 class="article-main-title">{{ $post->title }}</h1>

        <div class="article-meta-bar">
            <span>✍️ Ditulis oleh <strong>{{ $post->author->name ?? 'Tim Campus' }}</strong></span>
            <span>📅 {{ $post->created_at->translatedFormat('d F Y') }}</span>
            <span>⏱️ {{ $readMinutes }} menit baca</span>
        </div>

        @if($post->featured_image)
            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="article-featured-img">
        @endif

        <div class="article-body">
            {!! $post->content !!}
        </div>

        @if(count($tags) > 0)
            <div class="article-tags">
                <strong style="font-size: 0.9rem; color: #333;">Tags:</strong>
                @foreach($tags as $tag)
                    <span class="tag-chip">#{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    </div>
</article>
@endsection