@extends('layouts.front')

@section('title', 'Portofolio & Layanan | Campus Creative')

@push('styles')
<style>
    /* ==========================================================================
       Variabel Warna (Proporsi 60% Putih, 20% Hitam, 20% Oranye)
       ========================================================================== */
    :root{ --color-white: #ffffff; --color-white-soft: #f9fafb; --color-black: #000000; --color-black-soft: #111111; --color-orange: #ff6b00; --color-orange-hover: #e05e00; --color-text-muted: #52525b; --color-border: #e4e4e7; --max-width-canvas: 1360px;}

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body{ font-family: 'Inter', system-ui, -apple-system, sans-serif; color: var(--color-black); background-color: var(--color-white); overflow-x: hidden;}
    .wide-container{ max-width: var(--max-width-canvas); margin: 0 auto; padding: 0 32px; position: relative; z-index: 2;}

    /* ==========================================================================
       1. Hero Header Section (20% Hitam + Aksen Geometris & Breadcrumb)
       ========================================================================== */
    .porto-hero-section{ position: relative; background-image: linear-gradient(135deg, rgba(0, 0, 0, 0.90) 0%, rgba(0, 0, 0, 0.78) 100%), url("{{ asset('assets/img/tentang-bg.jpg')}}"); background-size: cover; background-position: center center; background-repeat: no-repeat; min-height: 400px; padding: 10.5rem 0 6.5rem 0; display: flex; align-items: center; justify-content: center; text-align: center; color: var(--color-white); border-bottom: 4px solid var(--color-orange); overflow: hidden;}

    /* Aksen Geometris Halus */
    .porto-hero-section::before{ content: ""; position: absolute; inset: 0; background-image: radial-gradient(rgba(255, 107, 0, 0.18) 1px, transparent 1px); background-size: 28px 28px; pointer-events: none; z-index: 1;}
    .porto-hero-section::after{ content: ""; position: absolute; right: -80px; bottom: -80px; width: 280px; height: 280px; border: 2px solid rgba(255, 107, 0, 0.25); transform: rotate(45deg); pointer-events: none; z-index: 1;}
    .porto-hero-content h1{ font-size: 3.4rem; font-weight: 900; letter-spacing: -1.2px; margin-bottom: 1rem; color: var(--color-white);}
    .porto-hero-content h1 span{ color: var(--color-orange);}
    .porto-breadcrumb{ display: inline-flex; align-items: center; gap: 10px; font-size: 0.95rem; font-weight: 600; color: rgba(255, 255, 255, 0.75); background: rgba(255, 255, 255, 0.06); padding: 8px 20px; border-radius: 999px; border: 1px solid rgba(255, 255, 255, 0.12);}
    .porto-breadcrumb a{ color: var(--color-white); text-decoration: none; transition: color 0.2s ease;}
    .porto-breadcrumb a:hover{ color: var(--color-orange);}
    .porto-breadcrumb .separator{ color: var(--color-orange); font-weight: 800;}
    /* ==========================================================================
       2. Portfolio Showcase & Filter Layanan (60% Putih Dominan)
       ========================================================================== */
    .portfolio-showcase-section{ background-color: var(--color-white); padding: 6.5rem 0 7.5rem 0; position: relative;}
    .porto-hero-content p{ color: rgba(255, 255, 255, 0.85); font-size: 1.15rem; max-width: 720px; margin: 0 auto 1.75rem auto; line-height: 1.7; font-weight: 400;}
    .showcase-header{ text-align: center; max-width: 740px; margin: 0 auto 2.75rem auto;}
    .showcase-header h2{ font-size: 2.5rem; font-weight: 900; letter-spacing: 0.5px; text-transform: uppercase; color: var(--color-black); margin-bottom: 1rem;}
    .showcase-header .title-accent{ width: 56px; height: 4px; background-color: var(--color-orange); margin: 0 auto 1.25rem auto; border-radius: 2px;}
    .showcase-header p{ color: var(--color-text-muted); font-size: 1.05rem; line-height: 1.7;}

    /* Tab Button Filter Layanan */
    .service-filter-tabs{ display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 10px; margin-bottom: 3.25rem;}
    .filter-tab-btn{ background-color: var(--color-white); color: var(--color-black); border: 1.5px solid var(--color-border); padding: 11px 22px; font-size: 0.84rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; border-radius: 8px; cursor: pointer; transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);}
    .filter-tab-btn:hover{ color: var(--color-orange); border-color: var(--color-orange); background-color: rgba(255, 107, 0, 0.04); transform: translateY(-2px);}
    .filter-tab-btn.active{ background-color: var(--color-orange); color: var(--color-white); border-color: var(--color-orange); box-shadow: 0 8px 20px rgba(255, 107, 0, 0.28);}

    /* Grid Portofolio 4 Kolom */
    .porto-showcase-grid{ display: grid; grid-template-columns: repeat(1, 1fr); gap: 18px;}
    @media (min-width: 640px){ .porto-showcase-grid{ grid-template-columns: repeat(2, 1fr);}}
    @media (min-width: 1024px){ .porto-showcase-grid{ grid-template-columns: repeat(4, 1fr);}}
    .porto-tile-item{ position: relative; aspect-ratio: 1 / 1; background-color: var(--color-black-soft); border-radius: 12px; overflow: hidden; border: 1px solid var(--color-border); transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.3s ease;}
    .porto-tile-item.is-hidden{ display: none;}
    .porto-tile-item:hover{ transform: translateY(-4px); box-shadow: 0 18px 36px rgba(0, 0, 0, 0.14); border-color: var(--color-orange);}

    .porto-tile-link{ display: block; width: 100%; height: 100%; text-decoration: none; position: relative;}
    .porto-tile-link img{ width: 100%; height: 100%; object-fit: cover; object-position: center; transition: transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);}
    .porto-tile-item:hover .porto-tile-link img{ transform: scale(1.07);}

    /* Badge Kategori Pojok Kiri Atas */
    .porto-tile-badge{ position: absolute; top: 14px; left: 14px; z-index: 2; background-color: rgba(0, 0, 0, 0.82); color: var(--color-white); font-size: 0.72rem; font-weight: 700; padding: 5px 12px; border-radius: 6px; border-left: 3px solid var(--color-orange); letter-spacing: 0.4px; transition: opacity 0.25s ease;}
    .porto-tile-item:hover .porto-tile-badge{ opacity: 0;}

    /* Indikator Mini Play di Pojok Kanan Bawah untuk Item Video */
    .porto-video-pill{ position: absolute; bottom: 14px; right: 14px; z-index: 2; background-color: var(--color-orange); color: var(--color-white); width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4); transition: opacity 0.25s ease;}
    .porto-tile-item:hover .porto-video-pill{ opacity: 0;}

    /* Hover Overlay Hitam Pekat + Aksen Oranye */
    .porto-tile-overlay{ position: absolute; inset: 0; z-index: 3; background: linear-gradient(180deg, rgba(0, 0, 0, 0.80) 0%, rgba(0, 0, 0, 0.95) 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 1.75rem; opacity: 0; transition: opacity 0.3s ease;}
    .porto-tile-item:hover .porto-tile-overlay{ opacity: 1;}

    .porto-overlay-icon{ width: 46px; height: 46px; border-radius: 50%; background-color: var(--color-orange); color: var(--color-white); display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; transform: translateY(10px); transition: transform 0.3s ease;}
    .porto-tile-item:hover .porto-overlay-icon{ transform: translateY(0);}

    .porto-overlay-title{ color: var(--color-white); font-size: 1.1rem; font-weight: 800; line-height: 1.35; margin-bottom: 0.45rem; transform: translateY(10px); transition: transform 0.35s ease;}
    .porto-tile-item:hover .porto-overlay-title{ transform: translateY(0);}

    .porto-overlay-cat{ color: var(--color-orange); font-size: 0.76rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; transform: translateY(10px); transition: transform 0.4s ease;}
    .porto-tile-item:hover .porto-overlay-cat{ transform: translateY(0);}

    /* Empty State Filter */
    .porto-empty-filter{ display: none; text-align: center; padding: 4rem 1.5rem; border: 1.5px dashed var(--color-border); border-radius: 12px; background-color: var(--color-white-soft); color: var(--color-text-muted);}
    .porto-empty-filter.visible{ display: block;}
    .porto-empty-filter p{ font-size: 1.05rem; margin-bottom: 1rem;}

    /* ==========================================================================
       3. CTA Section (20% Hitam & Aksen Oranye)
       ========================================================================== */
    .cta-section{ position: relative; background-color: var(--color-black); color: var(--color-white); padding: 6.5rem 0; text-align: center; border-top: 4px solid var(--color-orange); overflow: hidden;}
    .cta-section::before{ content: ""; position: absolute; left: -60px; top: -60px; width: 220px; height: 220px; border: 2px solid rgba(255, 107, 0, 0.22); transform: rotate(45deg); pointer-events: none;}
    .cta-section h2{ font-size: 2.8rem; margin-bottom: 1.25rem; color: var(--color-white); font-weight: 900; letter-spacing: -1px;}
    .cta-section h2 span{ color: var(--color-orange);}
    .cta-section p{ font-size: 1.15rem; line-height: 1.75; max-width: 720px; margin: 0 auto 2.5rem auto; color: rgba(255, 255, 255, 0.8);}
    .btn-cta-max{ display: inline-block; background: var(--color-orange); color: var(--color-white); padding: 18px 44px; border-radius: 10px; text-decoration: none; font-weight: 800; font-size: 1.05rem; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); box-shadow: 0 12px 30px rgba(255, 107, 0, 0.3);}
    .btn-cta-max:hover{ background: var(--color-orange-hover); transform: translateY(-3px); box-shadow: 0 18px 38px rgba(255, 107, 0, 0.42);}
    /* Pop-up Lightbox Gambar */
    .porto-lightbox{ position: fixed; inset: 0; z-index: 9999; background: rgba(0, 0, 0, 0.88); backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 24px; opacity: 0; visibility: hidden; transition: opacity 0.25s ease, visibility 0.25s ease;}
    .porto-lightbox.is-open{ opacity: 1; visibility: visible;}
    .porto-lightbox-dialog{ position: relative; max-width: 960px; width: 100%; background: var(--color-black-soft); border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 16px; overflow: hidden; box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6); transform: scale(0.96); transition: transform 0.25s ease;}
    .porto-lightbox.is-open .porto-lightbox-dialog{ transform: scale(1);}
    .porto-lightbox-close{ position: absolute; top: 14px; right: 14px; z-index: 5; width: 40px; height: 40px; border-radius: 50%; border: 1px solid rgba(255, 255, 255, 0.2); background: rgba(0, 0, 0, 0.75); color: var(--color-white); font-size: 1.5rem; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s ease, border-color 0.2s ease;}
    .porto-lightbox-close:hover{ background: var(--color-orange); border-color: var(--color-orange);}
    .porto-lightbox-img-wrap{ background: #080808; display: flex; align-items: center; justify-content: center; max-height: 75vh; overflow: auto;}
    .porto-lightbox-img-wrap img{ max-width: 100%; max-height: 75vh; width: auto; height: auto; object-fit: contain; display: block;}
    .porto-lightbox-footer{ padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; border-top: 1px solid rgba(255, 255, 255, 0.1);}
    .porto-lightbox-cat{ display: block; color: var(--color-orange); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;}
    .porto-lightbox-title{ color: var(--color-white); font-size: 1.15rem; font-weight: 800; margin: 0;}
    .porto-lightbox-ext-btn{ background: var(--color-orange); color: var(--color-white); text-decoration: none; font-size: 0.85rem; font-weight: 700; padding: 10px 18px; border-radius: 8px; transition: background 0.2s ease;}
    .porto-lightbox-ext-btn:hover{ background: var(--color-orange-hover);}
    @media (max-width: 768px) {
        .wide-container { padding: 0 20px; }
        .porto-hero-section { padding: 8.5rem 0 4.5rem 0; min-height: 320px; }
        .porto-hero-content h1 { font-size: 2.4rem; }
        .showcase-header h2, .cta-section h2 { font-size: 2rem; }
        .service-filter-tabs { gap: 8px; }
        .filter-tab-btn { padding: 9px 14px; font-size: 0.76rem; }
    }
</style>
@endpush

@section('content')

    {{-- 1. Hero Header dengan Breadcrumb --}}
    <section class="porto-hero-section">
        <div class="wide-container">
            <div class="porto-hero-content">
                <h1>Portofolio <span>Kami</span></h1>
                <p>Menampilkan karya kreatif dan solusi digital terbaik yang dirancang untuk memperkuat identitas serta mendorong pertumbuhan bisnis Anda di era digital.</p>
            </div>
        </div>
    </section>

    {{-- 2. Galeri Proyek & Button Filter Per Layanan --}}
    <section class="portfolio-showcase-section">
        <div class="wide-container">
            <div class="showcase-header">
                <h2>Karya & Proyek Kami</h2>
                <div class="title-accent"></div>
                <p>Pilih kategori layanan di bawah ini untuk melihat hasil karya dan proyek dari masing-masing divisi layanan Campus Creative.</p>
            </div>

            @php
                // Daftar 6 layanan utama perusahaan
                $defaultServices = [
                    'social-media-management'   => 'Social Media Management',
                    'desain-feed-instagram'     => 'Desain Feed Instagram',
                    'branding-kit'              => 'Branding Kit',
                    'photography-videography'   => 'Photography & Videography',
                    'editing-video'             => 'Editing Video',
                    'desain-ui-ux-prototype'    => 'Desain UI & UX Prototype',
                ];

                $filterCategories = collect($defaultServices);

                // Gabungkan jika ada layanan tambahan dari database ($services)
                if (isset($services) && count($services) > 0) {
                    foreach ($services as $srv) {
                        $slug = \Illuminate\Support\Str::slug($srv->title);
                        if ($slug && !$filterCategories->has($slug)) {
                            $filterCategories->put($slug, $srv->title);
                        }
                    }
                }

                // Data Statis Portofolio untuk masing-masing layanan
                $staticPortfolios = [
                    // 1. Social Media Management
                    [
                        'title'    => 'Kampanye Digital & Kalender Konten F&B',
                        'category' => 'Social Media Management',
                        'slug'     => 'social-media-management',
                        'image'    => 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],
                    [
                        'title'    => 'Strategi Pertumbuhan Akun Brand Fashion',
                        'category' => 'Social Media Management',
                        'slug'     => 'social-media-management',
                        'image'    => 'https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],

                    // 2. Desain Feed Instagram
                    [
                        'title'    => 'Microblog Edukasi & Carousel Interaktif',
                        'category' => 'Desain Feed Instagram',
                        'slug'     => 'desain-feed-instagram',
                        'image'    => 'https://images.unsplash.com/photo-1611162616305-c69b3fa7fbe0?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],
                    [
                        'title'    => 'Puzzle Grid & Template Promo Produk',
                        'category' => 'Desain Feed Instagram',
                        'slug'     => 'desain-feed-instagram',
                        'image'    => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],

                    // 3. Branding Kit
                    [
                        'title'    => 'Identitas Visual & Brand Guidelines Kopi Nusantara',
                        'category' => 'Branding Kit',
                        'slug'     => 'branding-kit',
                        'image'    => 'https://images.unsplash.com/photo-1600132806370-bf17e65e942f?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],
                    [
                        'title'    => 'Perancangan Logo, Kemasan & Kartu Nama UMKM',
                        'category' => 'Branding Kit',
                        'slug'     => 'branding-kit',
                        'image'    => 'https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],

                    // 4. Photography & Videography
                    [
                        'title'    => 'Foto Katalog Produk Komersial Studio',
                        'category' => 'Photography & Videography',
                        'slug'     => 'photography-videography',
                        'image'    => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],
                    [
                        'title'    => 'Dokumentasi Event & Video Profil Perusahaan',
                        'category' => 'Photography & Videography',
                        'slug'     => 'photography-videography',
                        'image'    => 'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],

                    // 5. Editing Video (3 File Video Google Drive dengan Thumbnail Otomatis + Fallback)
                    [
                        'title'    => 'HOMI — Video Promosi & Konten Kreatif',
                        'category' => 'Editing Video',
                        'slug'     => 'editing-video',
                        'image'    => 'https://drive.google.com/thumbnail?id=14ubtzVhmMzDeJzszijdGMeFbbiD7Ec5q&sz=w1000',
                        'fallback' => 'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?auto=format&fit=crop&w=800&q=80',
                        'link'     => 'https://drive.google.com/file/d/14ubtzVhmMzDeJzszijdGMeFbbiD7Ec5q/view?usp=drive_link',
                        'is_video' => true,
                    ],
                    [
                        'title'    => 'RUMI — Video Branding & Kampanye Visual',
                        'category' => 'Editing Video',
                        'slug'     => 'editing-video',
                        'image'    => 'https://drive.google.com/thumbnail?id=1WYI8Ze8cIDpvgS5ZRBI_DVyxj9vRy2TB&sz=w1000',
                        'fallback' => 'https://images.unsplash.com/photo-1536240478700-b869070f9279?auto=format&fit=crop&w=800&q=80',
                        'link'     => 'https://drive.google.com/file/d/1WYI8Ze8cIDpvgS5ZRBI_DVyxj9vRy2TB/view?usp=drive_link',
                        'is_video' => true,
                    ],
                    [
                        'title'    => 'WE GYM — Video Workout & Reels (Back Day)',
                        'category' => 'Editing Video',
                        'slug'     => 'editing-video',
                        'image'    => 'https://drive.google.com/thumbnail?id=1snamvID5RktUiBSYyc0YK4H--1qf5lNi&sz=w1000',
                        'fallback' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=800&q=80',
                        'link'     => 'https://drive.google.com/file/d/1snamvID5RktUiBSYyc0YK4H--1qf5lNi/view?usp=sharing',
                        'is_video' => true,
                    ],

                    // 6. Desain UI & UX Prototype
                    [
                        'title'    => 'UI/UX Aplikasi Mobile Pemesanan & E-Wallet',
                        'category' => 'Desain UI & UX Prototype',
                        'slug'     => 'desain-ui-ux-prototype',
                        'image'    => 'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],
                    [
                        'title'    => 'Redesign Dashboard Web & Interactive Prototype Figma',
                        'category' => 'Desain UI & UX Prototype',
                        'slug'     => 'desain-ui-ux-prototype',
                        'image'    => 'https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?auto=format&fit=crop&w=800&q=80',
                        'fallback' => '',
                        'link'     => '#',
                        'is_video' => false,
                    ],
                ];
            @endphp

            {{-- Button Filter Layanan --}}
            <div class="service-filter-tabs" role="tablist" aria-label="Filter Portofolio Berdasarkan Layanan">
                <button type="button" class="filter-tab-btn active" data-filter="all" role="tab" aria-selected="true">
                    Semua Layanan
                </button>
                @foreach($filterCategories as $slug => $label)
                    <button type="button" class="filter-tab-btn" data-filter="{{ $slug }}" role="tab" aria-selected="false">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Grid Item Portofolio (Dinamis jika tersedia + Versi Statis) --}}
            <div class="porto-showcase-grid" id="portoGrid">
                {{-- 1. Render Data Dinamis dari Database jika sudah ada --}}
                @if(isset($portfolios) && count($portfolios) > 0)
                    @foreach($portfolios as $portfolio)
                        @php
                            $categorySlug = \Illuminate\Support\Str::slug($portfolio->category);
                            $isVideo = \Illuminate\Support\Str::startsWith($portfolio->image, ['http://', 'https://']);
                            $thumbSrc = $isVideo ? $portfolio->image : asset('storage/' . $portfolio->image);
                        @endphp
                        <div class="porto-tile-item" data-category="{{ $categorySlug }}">
                            @if($isVideo)
                                <a href="{{ $portfolio->link ?: '#' }}" target="_blank" rel="noopener noreferrer" class="porto-tile-link">
                            @else
                                <div role="button" tabindex="0" class="porto-tile-link" style="cursor: pointer;"
                                    onclick="openPortoLightbox(this)"
                                    onkeydown="if(event.key==='Enter'||event.key===' ') openPortoLightbox(this)"
                                    data-img="{{ $thumbSrc }}"
                                    data-title="{{ $portfolio->title }}"
                                    data-category="{{ $portfolio->category }}"
                                    data-link="{{ $portfolio->link }}">
                            @endif

                                <span class="porto-tile-badge">{{ $portfolio->category }}</span>

                                @if($isVideo)
                                    <span class="porto-video-pill" aria-hidden="true" title="Putar Video">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                            <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                        </svg>
                                    </span>
                                @endif

                                <img src="{{ $thumbSrc }}" alt="{{ $portfolio->title }}" loading="lazy" data-fallback="{{ asset('assets/img/dumb.jpg') }}">

                                <div class="porto-tile-overlay">
                                    <div class="porto-overlay-icon" aria-hidden="true">
                                        @if($isVideo)
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                                <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                            </svg>
                                        @else
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        @endif
                                    </div>
                                    <h3 class="porto-overlay-title">{{ $portfolio->title }}</h3>
                                    <span class="porto-overlay-cat">{{ $isVideo ? 'Tonton Video • ' . $portfolio->category : 'Lihat Gambar • ' . $portfolio->category }}</span>
                                </div>

                            @if($isVideo)
                                </a>
                            @else
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    {{-- 2. Render Versi Statis untuk Setiap Layanan --}}
                    @foreach($staticPortfolios as $item)
                        <div class="porto-tile-item" data-category="{{ $item['slug'] }}">
                            <a href="{{ $item['link'] }}" {!! $item['link'] !== '#' ? 'target="_blank" rel="noopener noreferrer"' : '' !!} class="porto-tile-link">
                                <span class="porto-tile-badge">{{ $item['category'] }}</span>

                                @if($item['is_video'])
                                    <span class="porto-video-pill" aria-hidden="true" title="Putar Video">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                            <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                        </svg>
                                    </span>
                                @endif

                                <img
                                    src="{{ $item['image'] }}"
                                    alt="{{ $item['title'] }}"
                                    loading="lazy"
                                    data-fallback="{{ $item['fallback'] }}"
                                >

                                <div class="porto-tile-overlay">
                                    <div class="porto-overlay-icon" aria-hidden="true">
                                        @if($item['is_video'])
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                                <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                            </svg>
                                        @else
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        @endif
                                    </div>
                                    <h3 class="porto-overlay-title">{{ $item['title'] }}</h3>
                                    <span class="porto-overlay-cat">{{ $item['is_video'] ? 'Tonton Video • ' . $item['category'] : $item['category'] }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- Empty State jika kategori tertentu tidak memiliki item --}}
            <div class="porto-empty-filter" id="portoEmptyState">
                <p>Belum ada portofolio yang ditampilkan untuk kategori layanan <strong id="selectedServiceName">ini</strong>.</p>
                <button type="button" class="filter-tab-btn active" onclick="document.querySelector('.filter-tab-btn[data-filter=\'all\']').click()">
                    Tampilkan Semua Portofolio
                </button>
            </div>
        </div>
    </section>

    {{-- 3. CTA Section --}}
    <section class="cta-section">
        <div class="wide-container">
            <h2>Butuh Solusi <span>Custom?</span></h2>
            <p>Setiap bisnis memiliki keunikannya masing-masing. Diskusikan secara langsung rancangan sistem atau strategi kampanye yang spesifik dengan tim spesialis kami hari ini.</p>
            <a href="https://wa.me/62816282136" class="btn-cta-max" target="_blank" rel="noopener noreferrer">Hubungi Kami via WhatsApp</a>
        </div>
    </section>

    {{-- Pop-up Lightbox Gambar Portofolio --}}
    <div id="portoLightboxModal" class="porto-lightbox" aria-hidden="true" onclick="closePortoLightbox(event)">
        <div class="porto-lightbox-dialog" onclick="event.stopPropagation()">
            <button type="button" class="porto-lightbox-close" aria-label="Tutup Pop-up" onclick="closePortoLightbox()">&times;</button>
            <div class="porto-lightbox-img-wrap">
                <img id="portoLightboxImg" src="" alt="">
            </div>
            <div class="porto-lightbox-footer">
                <div>
                    <span id="portoLightboxCat" class="porto-lightbox-cat"></span>
                    <h3 id="portoLightboxTitle" class="porto-lightbox-title"></h3>
                </div>
                <a id="portoLightboxLink" href="#" target="_blank" rel="noopener noreferrer" class="porto-lightbox-ext-btn" style="display: none;">
                    Kunjungi Proyek ↗
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Ganti sumber gambar ke URL cadangan jika thumbnail utama gagal dimuat
        document.querySelectorAll('#portoGrid img[data-fallback]').forEach(function (img) {
            const fallbackSrc = img.getAttribute('data-fallback');
            if (!fallbackSrc) return;

            const applyFallback = function () {
                if (img.getAttribute('src') !== fallbackSrc) {
                    img.setAttribute('src', fallbackSrc);
                }
            };

            img.addEventListener('error', applyFallback);

            // Tangani kegagalan yang sudah terjadi sebelum listener terpasang
            if (img.complete && img.naturalWidth === 0) {
                applyFallback();
            }
        });

        const filterButtons = document.querySelectorAll('.service-filter-tabs .filter-tab-btn');
        const portfolioItems = document.querySelectorAll('#portoGrid .porto-tile-item');
        const emptyState = document.getElementById('portoEmptyState');
        const selectedServiceLabel = document.getElementById('selectedServiceName');

        if (!filterButtons.length || !portfolioItems.length) return;

        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                const selectedFilter = this.getAttribute('data-filter');

                // Perbarui status tombol aktif
                filterButtons.forEach(btn => {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-selected', 'false');
                });
                this.classList.add('active');
                this.setAttribute('aria-selected', 'true');

                // Filter item portofolio berdasarkan layanan
                let visibleCount = 0;
                portfolioItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');
                    if (selectedFilter === 'all' || itemCategory === selectedFilter) {
                        item.classList.remove('is-hidden');
                        visibleCount++;
                    } else {
                        item.classList.add('is-hidden');
                    }
                });

                // Tampilkan pesan jika layanan yang dipilih belum memiliki item
                if (emptyState) {
                    if (visibleCount === 0) {
                        if (selectedServiceLabel) {
                            selectedServiceLabel.textContent = this.textContent.trim();
                        }
                        emptyState.classList.add('visible');
                    } else {
                        emptyState.classList.remove('visible');
                    }
                }
            });
        });
    });
    window.openPortoLightbox = function (el) {
        const modal = document.getElementById('portoLightboxModal');
        const img = document.getElementById('portoLightboxImg');
        const title = document.getElementById('portoLightboxTitle');
        const cat = document.getElementById('portoLightboxCat');
        const extLink = document.getElementById('portoLightboxLink');

        img.src = el.getAttribute('data-img');
        img.alt = el.getAttribute('data-title');
        title.textContent = el.getAttribute('data-title');
        cat.textContent = el.getAttribute('data-category');

        const projectUrl = el.getAttribute('data-link');
        if (projectUrl && projectUrl !== '#') {
            extLink.href = projectUrl;
            extLink.style.display = 'inline-block';
        } else {
            extLink.style.display = 'none';
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    };

    window.closePortoLightbox = function () {
        const modal = document.getElementById('portoLightboxModal');
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closePortoLightbox();
        }
    });
</script>
@endpush
