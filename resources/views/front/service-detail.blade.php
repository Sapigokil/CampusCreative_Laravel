@extends('layouts.front')

@section('title', $service->title . ' | Layanan Campus Creative')
@section('meta_description', 'Detail paket dan spesifikasi layanan ' . $service->title . ' oleh Campus Creative.')

@push('styles')
<style>
    /* =========================================
       1. BASE & HERO SECTION
       ========================================= */
    .sd-page-wrap,
    .sd-page-wrap *,
    .sd-page-wrap *::before,
    .sd-page-wrap *::after,
    .sd-modal,
    .sd-modal * {
        box-sizing: border-box;
    }

    .sd-container {
        max-width: 1140px;
        margin: 0 auto;
    }

    .sd-hero {
        background-color: #0f1115;
        color: #ffffff;
        padding: 9rem 1.5rem 5rem 1.5rem;
        border-bottom: 4px solid var(--color-orange, #ff6b00);
    }

    .sd-breadcrumb {
        font-size: 0.9rem;
        color: #a0aec0;
        margin-bottom: 1.25rem;
    }

    .sd-breadcrumb a {
        color: var(--color-orange, #ff6b00);
        text-decoration: none;
        font-weight: 600;
    }

    .sd-hero-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 3rem;
        align-items: center;
    }

    .sd-hero-title {
        font-size: 2.8rem;
        font-weight: 900;
        line-height: 1.2;
        margin: 0 0 1.2rem 0;
        color: #ffffff;
    }

    .sd-price-box {
        display: inline-block;
        background: rgba(255, 107, 0, 0.14);
        border: 1px solid rgba(255, 107, 0, 0.4);
        padding: 12px 20px;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }

    .sd-price-label {
        display: block;
        font-size: 0.8rem;
        color: #cbd5e1;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .sd-price-value {
        font-size: 1.65rem;
        font-weight: 900;
        color: var(--color-orange, #ff6b00);
    }

    .sd-price-strike {
        text-decoration: line-through;
        color: #94a3b8;
        font-size: 0.95rem;
        margin-right: 8px;
    }

    .sd-hero-img {
        width: 100%;
        border-radius: 14px;
        background: #ffffff;
        padding: 12px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
    }

    .sd-hero-img img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        display: block;
    }

    /* =========================================
       2. DESKRIPSI DETAIL & SIDEBAR RINGKASAN
       ========================================= */
    .sd-main-section {
        background: #ffffff;
        padding: 4.5rem 1.5rem;
    }

    .sd-content-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 3rem;
        align-items: start;
    }

    .sd-article-body {
        font-size: 1.05rem;
        line-height: 1.85;
        color: #334155;
    }

    .sd-article-body h2,
    .sd-article-body h3,
    .sd-article-body h4 {
        color: #0f1115;
        font-weight: 800;
        margin: 1.8rem 0 0.9rem 0;
    }

    .sd-article-body h2:first-child,
    .sd-article-body h3:first-child {
        margin-top: 0;
    }

    .sd-article-body ul,
    .sd-article-body ol {
        margin: 0 0 1.4rem 1.4rem;
    }

    .sd-article-body li {
        margin-bottom: 0.6rem;
    }

    .sd-article-body img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 1.2rem 0;
    }

    .sd-sidebar-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.8rem;
        position: sticky;
        top: 100px;
    }

    .sd-sidebar-card h3 {
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f1115;
        margin: 0 0 1rem 0;
        padding-bottom: 0.8rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .sd-checklist {
        list-style: none;
        padding: 0;
        margin: 0 0 1.5rem 0;
    }

    .sd-checklist li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 0.95rem;
        color: #334155;
        margin-bottom: 0.85rem;
        line-height: 1.5;
    }

    .sd-checklist li span.check-icon {
        color: var(--color-orange, #ff6b00);
        font-weight: 900;
    }

    .sd-btn-wa {
        display: block;
        width: 100%;
        text-align: center;
        background: var(--color-orange, #ff6b00);
        color: #ffffff;
        font-weight: 800;
        padding: 14px 20px;
        border-radius: 8px;
        text-decoration: none;
        transition: background 0.25s ease;
    }

    .sd-btn-wa:hover {
        background: #e05e00;
        color: #ffffff;
    }

    /* =========================================
       3. PILIHAN PAKET HARGA (FULL CONTAINER)
       ========================================= */
    .sd-packages-section {
        background: #f8fafc;
        padding: 0 1.5rem 1.5rem 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .sd-section-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .sd-section-header h2 {
        font-size: 2rem;
        font-weight: 800;
        color: #0f1115;
        margin: 0 0 0.5rem 0;
    }

    .sd-section-header p {
        color: #64748b;
        font-size: 1rem;
        margin: 0;
    }

    .sd-packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        align-items: stretch;
    }

    .sd-pkg-card {
        background: #ffffff;
        border: 2px solid var(--color-orange, #ff6b00);
        border-radius: 18px;
        padding: 2rem 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
    }

    .sd-pkg-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(255, 107, 0, 0.16);
    }

    .sd-pkg-card.is-popular {
        border-width: 3px;
        box-shadow: 0 10px 28px rgba(255, 107, 0, 0.18);
    }

    .sd-pkg-badge {
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        background: #0f1115;
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.8px;
        padding: 4px 14px;
        border-radius: 20px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .sd-pkg-title {
        text-align: center;
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f1115;
        margin: 0;
    }

    .sd-pkg-subtitle {
        text-align: center;
        font-size: 0.82rem;
        font-weight: 600;
        color: #64748b;
        margin-top: 4px;
    }

    .sd-pkg-features {
        list-style: none;
        padding: 0;
        margin: 1.4rem 0 1.6rem 0;
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }

    .sd-pkg-features li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 0.9rem;
        color: #1e293b;
        line-height: 1.45;
    }

    .sd-pkg-check {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 19px;
        height: 19px;
        min-width: 19px;
        background-color: var(--color-orange, #ff6b00);
        color: #ffffff;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-top: 2px;
    }

    .sd-pkg-footer {
        margin-top: auto;
    }

    .sd-pkg-prefix {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: #0f1115;
        margin-bottom: 6px;
        padding-left: 4px;
    }

    .sd-pkg-price-pill {
        background-color: var(--color-orange, #ff6b00);
        color: #ffffff;
        text-align: center;
        font-size: 1.35rem;
        font-weight: 800;
        padding: 11px 16px;
        border-radius: 12px;
        letter-spacing: 0.3px;
    }

    .sd-pkg-note {
        display: block;
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 7px;
        padding-left: 4px;
    }

    .sd-pkg-cta {
        display: block;
        width: 100%;
        text-align: center;
        margin-top: 14px;
        padding: 11px 14px;
        background-color: #0f1115;
        color: #ffffff !important;
        font-size: 0.88rem;
        font-weight: 700;
        border-radius: 10px;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .sd-pkg-cta:hover {
        background-color: var(--color-orange, #ff6b00);
    }

    /* =========================================
       4. PORTOFOLIO TERKAIT & MODAL LIGHTBOX
       ========================================= */
    .sd-related-section {
        background: #f8fafc;
        padding: 4.5rem 1.5rem;
        border-top: 1px solid #e2e8f0;
    }

    .sd-related-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 12px;
    }

    .sd-related-header h2 {
        font-size: 1.85rem;
        font-weight: 800;
        color: #0f1115;
        margin: 0 0 6px 0;
    }

    .sd-related-header p {
        color: #64748b;
        margin: 0;
    }

    .sd-related-link {
        color: var(--color-orange, #ff6b00);
        font-weight: 700;
        text-decoration: none;
    }

    .sd-related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .sd-porto-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        display: flex;
        flex-direction: column;
    }

    .sd-porto-card:hover {
        transform: translateY(-5px);
        border-color: var(--color-orange, #ff6b00);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
    }

    .sd-porto-thumb {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        background-color: #0f1115;
        overflow: hidden;
    }

    .sd-porto-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .sd-porto-card:hover .sd-porto-thumb img {
        transform: scale(1.05);
    }

    .sd-porto-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(15, 17, 21, 0.85);
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
    }

    .sd-porto-body {
        padding: 1.2rem 1.3rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex-grow: 1;
    }

    .sd-porto-cat {
        color: var(--color-orange, #ff6b00);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .sd-porto-title {
        color: #0f1115;
        font-size: 1.05rem;
        font-weight: 700;
        margin: 0 0 12px 0;
        line-height: 1.4;
    }

    .sd-porto-action {
        font-size: 0.85rem;
        font-weight: 600;
        color: #0f1115;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: auto;
    }

    .sd-porto-card:hover .sd-porto-action {
        color: var(--color-orange, #ff6b00);
    }

    /* Modal Lightbox */
    .sd-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(0, 0, 0, 0.85);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .sd-modal.active {
        display: flex;
    }

    .sd-modal-box {
        background: #ffffff;
        border-radius: 16px;
        max-width: 820px;
        width: 100%;
        overflow: hidden;
        position: relative;
        animation: sdFadeScale 0.2s ease;
    }

    @keyframes sdFadeScale {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .sd-modal-close {
        position: absolute;
        top: 12px;
        right: 14px;
        background: #0f1115;
        color: #ffffff;
        border: none;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        font-size: 18px;
        cursor: pointer;
        z-index: 10;
    }

    .sd-modal-media {
        width: 100%;
        max-height: 70vh;
        background: #000000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sd-modal-media img,
    .sd-modal-media video,
    .sd-modal-media iframe {
        width: 100%;
        max-height: 70vh;
        object-fit: contain;
        border: none;
    }

    .sd-modal-info {
        padding: 18px 24px;
    }

    .sd-modal-info h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f1115;
    }

    /* =========================================
       5. RESPONSIVE BREAKPOINTS
       ========================================= */
    @media (max-width: 992px) {
        .sd-hero-grid,
        .sd-content-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .sd-sidebar-card {
            position: static;
        }

        .sd-packages-grid,
        .sd-related-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .sd-hero {
            padding: 7rem 1rem 3.5rem 1rem;
        }

        .sd-hero-title {
            font-size: 1.95rem;
        }

        .sd-packages-section,
        .sd-main-section,
        .sd-related-section {
            padding: 3rem 1rem;
        }

        .sd-section-header h2,
        .sd-related-header h2 {
            font-size: 1.5rem;
        }

        .sd-packages-grid,
        .sd-related-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        .sd-pkg-card {
            padding: 1.6rem 1.2rem;
            border-radius: 14px;
        }

        .sd-pkg-card:hover,
        .sd-porto-card:hover {
            transform: none;
        }

        .sd-pkg-price-pill {
            font-size: 1.2rem;
        }

        .sd-modal {
            padding: 12px;
        }

        .sd-modal-media iframe {
            height: 240px !important;
        }

        .sd-modal-info {
            padding: 14px 16px;
        }

        .sd-modal-info h3 {
            font-size: 1.05rem;
        }
    }
</style>
@endpush

@section('content')
@php
    $featureItems = !empty($service->features)
        ? array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $service->features)))
        : [];
    $waMessage = urlencode("Halo Campus Creative, saya tertarik dan ingin konsultasi mengenai layanan *{$service->title}*.");
    $waUrl = "https://wa.me/62816282136?text={$waMessage}";
@endphp

<div class="sd-page-wrap">
    <!-- 1. Hero Header -->
    <header class="sd-hero">
        <div class="sd-container">
            <nav class="sd-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a> &rsaquo;
                <a href="{{ route('home') }}#layanan">Layanan</a> &rsaquo;
                <span>{{ $service->title }}</span>
            </nav>

            <div class="sd-hero-grid">
                <div>
                    <h1 class="sd-hero-title">{{ $service->title }}</h1>

                    <div class="sd-price-box">
                        <span class="sd-price-label">Investasi Mulai Dari</span>
                        @if($service->price_strike)
                            <span class="sd-price-strike">{{ $service->price_strike }}</span>
                        @endif
                        <span class="sd-price-value">Rp {{ $service->price }} ,-</span>
                    </div>

                    <div>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="sd-btn-wa" style="display: inline-block; width: auto; padding: 14px 28px;">
                            Konsultasi Layanan Ini via WhatsApp &rarr;
                        </a>
                    </div>
                </div>

                @if($service->thumbnail)
                    <div class="sd-hero-img">
                        <img src="{{ asset('storage/' . $service->thumbnail) }}" alt="{{ $service->title }}">
                    </div>
                @endif
            </div>
        </div>
    </header>

    <!-- 2. Konten Detail & Sidebar Ceklist -->
    <section class="sd-main-section">
        <div class="sd-container">
            <div class="sd-content-grid">
                <div class="sd-article-body">
                    @if(!empty($service->detail_content))
                        {!! $service->detail_content !!}
                    @else
                        <h3>Tentang Layanan {{ $service->title }}</h3>
                        <p>Campus Creative menyediakan layanan <strong>{{ $service->title }}</strong> yang dirancang secara profesional untuk membantu meningkatkan kualitas visual, kredibilitas, dan pertumbuhan bisnis Anda.</p>
                        <p>Silakan hubungi tim kami melalui tombol konsultasi di samping untuk berdiskusi mengenai kebutuhan spesifik proyek Anda.</p>
                    @endif
                </div>

                <aside class="sd-sidebar-card">
                    <h3>Cakupan Utama Paket</h3>
                    <ul class="sd-checklist">
                        @foreach($featureItems as $item)
                            <li>
                                <span class="check-icon">✓</span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="sd-btn-wa">
                        Pesan / Tanya Paket Ini
                    </a>
                    <a href="{{ route('home') }}#layanan" style="display: block; text-align: center; margin-top: 12px; font-size: 0.9rem; color: #64748b; text-decoration: none;">
                        &larr; Lihat Layanan Lainnya
                    </a>
                </aside>
            </div>
        </div>
    </section>

    <!-- 3. Pilihan Paket Harga (Tampil Penuh 1-4 Kolom) -->
    @if($service->packages->isNotEmpty())
    <section class="sd-packages-section">
        <div class="sd-container">
            <div class="sd-section-header">
                <h2>Pilihan Paket {{ $service->title }}</h2>
                <p>Pilih paket layanan yang paling sesuai dengan kebutuhan bisnis Anda</p>
            </div>

            <div class="sd-packages-grid">
                @foreach($service->packages as $pkg)
                    @php
                        $featureLines = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $pkg->features))));
                        $pkgWaMessage = urlencode("Halo Campus Creative, saya tertarik memesan layanan *{$service->title}* - Paket *{$pkg->name}* (Rp {$pkg->formatted_price}). Mohon informasi lebih lanjut.");
                    @endphp

                    <div class="sd-pkg-card {{ $pkg->is_popular ? 'is-popular' : '' }}">
                        @if($pkg->is_popular)
                            <span class="sd-pkg-badge">Paling Diminati</span>
                        @endif

                        <div>
                            <h3 class="sd-pkg-title">{{ $pkg->name }}</h3>
                            @if($pkg->subtitle)
                                <div class="sd-pkg-subtitle">{{ $pkg->subtitle }}</div>
                            @endif

                            <ul class="sd-pkg-features">
                                @foreach($featureLines as $line)
                                    <li>
                                        <span class="sd-pkg-check">&#10003;</span>
                                        <span>{{ $line }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="sd-pkg-footer">
                            @if($pkg->price_prefix)
                                <span class="sd-pkg-prefix">{{ $pkg->price_prefix }}</span>
                            @endif

                            <div class="sd-pkg-price-pill">
                                Rp {{ $pkg->formatted_price }}
                            </div>

                            @if($pkg->note)
                                <span class="sd-pkg-note">{{ $pkg->note }}</span>
                            @endif

                            <a href="https://wa.me/62816282136?text={{ $pkgWaMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="sd-pkg-cta">
                                Pilih Paket {{ $pkg->name }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    
    <!-- 4. Portofolio Terkait -->
    @if(isset($relatedPortfolios) && $relatedPortfolios->isNotEmpty())
    <section class="sd-related-section">
        <div class="sd-container">
            <div class="sd-related-header">
                <div>
                    <h2>Hasil Karya Terkait</h2>
                    <p>Contoh proyek {{ $service->title }} yang telah kami kerjakan.</p>
                </div>
                <a href="{{ route('home') }}#portofolio" class="sd-related-link">
                    Lihat Semua Portofolio &rarr;
                </a>
            </div>

            <div class="sd-related-grid">
                @foreach($relatedPortfolios as $item)
                    @php
                        // Sesuaikan nama kolom di bawah ini dengan model Portfolio / home.blade.php Anda
                        $rawThumb = $item->thumbnail ?? $item->image ?? $item->cover ?? $item->file ?? null;
                        $videoUrl = $item->video_url ?? $item->url ?? $item->link ?? $item->gdrive_url ?? '';
                        $isVideo  = !empty($videoUrl) || strtolower($item->type ?? '') === 'video';

                        // Cek apakah path gambar sudah berupa URL penuh atau path storage lokal
                        if ($rawThumb) {
                            $thumbUrl = \Illuminate\Support\Str::startsWith($rawThumb, ['http://', 'https://'])
                                ? $rawThumb
                                : asset('storage/' . ltrim($rawThumb, '/'));
                        } elseif ($isVideo && str_contains($videoUrl, 'drive.google.com')) {
                            // Otomatis ambil thumbnail dari Google Drive jika kolom gambar kosong
                            preg_match('/[-\w]{25,}/', $videoUrl, $matches);
                            $thumbUrl = isset($matches[0])
                                ? "https://drive.google.com/thumbnail?id={$matches[0]}&sz=w800"
                                : asset('images/placeholder.png');
                        } else {
                            $thumbUrl = asset('images/placeholder.png');
                        }
                    @endphp

                    @if($isVideo && !empty($videoUrl))
                        {{-- Jika Video: Klik langsung mengarah ke URL Video (Google Drive) --}}
                        <a href="{{ $videoUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="sd-porto-card"
                           style="text-decoration: none;">
                            <div class="sd-porto-thumb">
                                <img src="{{ $thumbUrl }}" alt="{{ $item->title }}" loading="lazy">
                                <span class="sd-porto-badge">&#9654; Video</span>
                            </div>
                            <div class="sd-porto-body">
                                <div>
                                    <div class="sd-porto-cat">{{ $item->category ?? $service->title }}</div>
                                    <h3 class="sd-porto-title">{{ $item->title }}</h3>
                                </div>
                                <span class="sd-porto-action">
                                    Tonton Video &nearr;
                                </span>
                            </div>
                        </a>
                    @else
                        {{-- Jika Foto / Desain: Klik membuka Modal Lightbox --}}
                        <div class="sd-porto-card"
                             onclick="openPortoPreview('{{ addslashes($item->title) }}', '{{ addslashes($item->category ?? $service->title) }}', '{{ $thumbUrl }}')">
                            <div class="sd-porto-thumb">
                                <img src="{{ $thumbUrl }}" alt="{{ $item->title }}" loading="lazy">
                                <span class="sd-porto-badge">Foto / Desain</span>
                            </div>
                            <div class="sd-porto-body">
                                <div>
                                    <div class="sd-porto-cat">{{ $item->category ?? $service->title }}</div>
                                    <h3 class="sd-porto-title">{{ $item->title }}</h3>
                                </div>
                                <span class="sd-porto-action">
                                    Lihat Pratinjau &rarr;
                                </span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>

<!-- Modal Lightbox Pratinjau Portofolio -->
<div id="sdPortoModal" class="sd-modal" onclick="if(event.target === this) closePortoPreview()">
    <div class="sd-modal-box">
        <button type="button" class="sd-modal-close" onclick="closePortoPreview()">&times;</button>
        <div id="sdPortoModalMedia" class="sd-modal-media"></div>
        <div class="sd-modal-info">
            <div id="sdPortoModalCat" class="sd-porto-cat"></div>
            <h3 id="sdPortoModalTitle"></h3>
        </div>
    </div>
</div>

<script>
    function openPortoPreview(title, category, imageUrl) {
        const modal = document.getElementById('sdPortoModal');
        const mediaContainer = document.getElementById('sdPortoModalMedia');
        document.getElementById('sdPortoModalTitle').textContent = title;
        document.getElementById('sdPortoModalCat').textContent = category;

        mediaContainer.innerHTML = `<img src="${imageUrl}" alt="${title}">`;
        modal.classList.add('active');
    }

    function closePortoPreview() {
        const modal = document.getElementById('sdPortoModal');
        modal.classList.remove('active');
        document.getElementById('sdPortoModalMedia').innerHTML = '';
    }
</script>
@endsection