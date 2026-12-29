<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Campus Creative | Agensi Digital Semarang')</title>
    <meta name="description" content="@yield('meta_description', 'Campus Creative hadir membantu brand dan bisnis Anda tumbuh melalui Social Media Management, Desain Feed Instagram, Branding Kit, serta Produksi Konten Kreatif di Semarang.')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    {{-- Open Graph --}}
    <meta property="og:site_name" content="Campus Creative">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', 'Campus Creative | Agensi Digital Semarang')">
    <meta property="og:description" content="@yield('meta_description', 'Campus Creative hadir membantu brand dan bisnis Anda tumbuh melalui Social Media Management, Desain Feed Instagram, Branding Kit, serta Produksi Konten Kreatif di Semarang.')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('storage/logo.png'))">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'Campus Creative | Agensi Digital Semarang')">
    <meta name="twitter:description" content="@yield('meta_description', 'Campus Creative hadir membantu brand dan bisnis Anda tumbuh melalui Social Media Management, Desain Feed Instagram, Branding Kit, serta Produksi Konten Kreatif di Semarang.')">
    <meta name="twitter:image" content="@yield('og_image', asset('storage/logo.png'))">

    @stack('head')

    <style>
        /* ==========================================================================
           Variabel Warna (60% Putih, 20% Gelap, 20% Oranye)
           ========================================================================== */
        :root{ --color-white: #ffffff; --color-white-off: #f8fafc; --color-dark-grey: #0f1115; --color-grey-text: #475569; --color-grey-light: #94a3b8; --color-orange: #ff6b00; --color-orange-hover: #e05e00; --color-orange-light: #fff5ee; --color-border: #e2e8f0;}
        body{ background-color: var(--color-white); color: var(--color-grey-text); font-family: 'Inter', system-ui, -apple-system, sans-serif; margin: 0; padding: 0; line-height: 1.6; overflow-x: hidden;}
        .container{ width: 90%; max-width: 1440px; margin: 0 auto;}

        /* ==========================================================================
           Navigasi / Header (Glassmorphism & Clean Style)
           ========================================================================== */
        .site-header{ background-color: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); box-shadow: 0 4px 20px rgba(15, 17, 21, 0.03); position: sticky; top: 0; z-index: 999; border-bottom: 1px solid var(--color-border);}
        .nav-container{ display: flex; justify-content: space-between; align-items: center; padding: 1.2rem 40px; position: relative;}
        .logo { font-size: 1.6rem; font-weight: 900; color: var(--color-dark-grey); text-decoration: none; letter-spacing: -0.5px; display: inline-flex; align-items: center;}
        .logo span{ color: var(--color-orange);}
        .logo img{ max-height: 45px; width: auto; display: block;}
        .main-nav ul{ list-style: none; display: flex; align-items: center; gap: 2.5rem; margin: 0; padding: 0;}
        .main-nav a{ text-decoration: none; color: var(--color-dark-grey); font-weight: 700; font-size: 0.95rem; transition: color 0.3s ease;}
        .main-nav a:hover{ color: var(--color-orange);}
        .footer-socials {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 1.25rem;
        }
        .footer-social-link {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .footer-social-link:hover {
            background: #ff6b00;
            border-color: #ff6b00;
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Tombol Login di Navbar */
        .main-nav a.nav-btn-login{ background-color: var(--color-orange); color: var(--color-white) !important; padding: 10px 24px; border-radius: 12px; font-weight: 700; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); box-shadow: 0 8px 20px rgba(255, 107, 0, 0.25);}
        .main-nav a.nav-btn-login:hover{ background-color: var(--color-orange-hover); transform: translateY(-2px); box-shadow: 0 12px 25px rgba(255, 107, 0, 0.35);}
       
        /* Tombol Global */
        .btn { display: inline-block; padding: 15px 35px; text-decoration: none; border-radius: 12px; font-weight: 700; transition: all 0.3s ease; border: none; cursor: pointer;}
        .btn-primary{ background-color: var(--color-orange); color: var(--color-white); box-shadow: 0 10px 30px rgba(255, 107, 0, 0.3);}
        .btn-primary:hover{ transform: translateY(-3px); box-shadow: 0 15px 35px rgba(255, 107, 0, 0.4); background-color: var(--color-orange-hover);}
        .btn-secondary{ background-color: transparent; color: var(--color-dark-grey); border: 2px solid var(--color-dark-grey);}
        .btn-secondary:hover{ background-color: var(--color-dark-grey); color: var(--color-white); transform: translateY(-3px);}

        /* Burger Nav on Mobile */
        .menu-toggle{ display: none; flex-direction: column; justify-content: center; gap: 5px; width: 42px; height: 42px; background: transparent; border: 1px solid var(--color-border); border-radius: 10px; cursor: pointer; padding: 0 9px; margin-left: auto;}
        .menu-toggle span{ display: block; width: 100%; height: 2px; background-color: var(--color-dark-grey); border-radius: 2px; transition: transform 0.3s ease, opacity 0.3s ease;}

        /* ==========================================================================
           Responsif Mobile & Tablet (<= 992px)
           ========================================================================== */
        @media (max-width: 992px) {
            .nav-container{ padding: 1rem 20px; flex-direction: row; justify-content: space-between; align-items: center;}
            .menu-toggle{ display: flex;}
            /* Dropdown menu di sisi kanan dengan jarak dari pinggir layar */
            .main-nav{ display: none; position: absolute; top: calc(100% + 8px); right: 20px; width: 240px; background-color: var(--color-white); border: 1px solid var(--color-border); border-radius: 16px; padding: 1rem; box-shadow: 0 15px 35px rgba(15, 17, 21, 0.1); z-index: 1000;}
            .main-nav.is-open{ display: block;}
            .main-nav ul{ flex-direction: column; align-items: flex-end; gap: 0.35rem;}
            .main-nav ul li{ width: 100%;}
            .main-nav ul li a{ display: block; text-align: center; padding: 0.65rem 0.85rem; border-radius: 10px;}
            .main-nav ul li a:hover{ background-color: var(--color-orange-light);}
            .main-nav a.nav-btn-login{ text-align: center; margin-top: 0.5rem;}

            /* Penyesuaian Footer di Mobile */
            .site-footer{ padding: 4rem 0 2rem 0;}
            .footer-grid{ grid-template-columns: 1fr; gap: 2rem; margin-bottom: 2.5rem;}
            .footer-col h4{ margin-bottom: 0.85rem;}
        }

        /* ==========================================================================
           Footer (20% Gelap Elegan)
           ========================================================================== */
        .site-footer{ background: linear-gradient(180deg, #161922 0%, #050608 100%); color: var(--color-white); padding: 7rem 0 3rem 0; border-top: 1px solid rgba(255,255,255,0.06);}
        .footer-grid{ display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 3rem; margin-bottom: 4rem;}
        .footer-col h4{ color: var(--color-orange); margin-bottom: 1.5rem; font-size: 1.2rem; font-weight: 800; letter-spacing: -0.5px;}
        .footer-col p, .footer-col ul{ font-size: 0.95rem; list-style: none; padding: 0; margin: 0; color: var(--color-grey-light); line-height: 1.8;}
        .footer-col ul li{ margin-bottom: 0.9rem;}
        .footer-col ul li a{ color: inherit; text-decoration: none; transition: color 0.3s ease;}
        .footer-col ul li a:hover{ color: var(--color-orange);}
        .footer-bottom{ border-top: 1px solid rgba(255,255,255,0.08); padding-top: 2rem; text-align: center; font-size: 0.85rem; color: var(--color-grey-light); opacity: 0.7;}
    </style>

    @stack('styles')

</head>
<body>
    <header class="site-header">
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('/assets/img/logo.png') }}" alt="Campus Creative Logo">
            </a>
            <button type="button" class="menu-toggle" aria-label="Buka Menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <nav class="main-nav" id="mainNav">
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('front.about') }}">Tentang</a></li>
                    <li><a href="{{ route('home') }}/#layanan">Layanan</a></li>
                    <li><a href="{{ route('front.porto') }}">Portofolio</a></li>
                    <li><a href="{{ route('front.blog.index') }}">Artikel</a></li>
                    <li><a href="{{ route('login') }}" class="nav-btn-login">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <a href="{{ route('home') }}" class="logo" style="color: var(--color-white); margin-bottom: 1.5rem; display: block;">Campus <span>Creative</span></a>
                <p>{{ $footer?->description ?? 'Agensi kreatif dan manajemen media sosial di Semarang. Kami berfokus pada visual yang berkarakter, konten yang relevan, dan strategi terukur untuk membantu brand Anda tumbuh secara digital.' }}</p>
            </div>

            <div class="footer-col">
                <h4>Layanan Kami</h4>
                <ul>
                    @forelse($footerServices as $srv)
                        <li>
                            <a href="{{ route('home') }}/#layanan">{{ $srv->title }}</a>
                        </li>
                    @empty
                        <li><a href="{{ route('home') }}/#layanan">Social Media Management</a></li>
                        <li><a href="{{ route('home') }}/#layanan">Desain Feed Instagram</a></li>
                        <li><a href="{{ route('home') }}/#layanan">Branding Kit &amp; Desain Grafis</a></li>
                        <li><a href="{{ route('home') }}/#layanan">Photography, Videography &amp; Editing</a></li>
                        <li><a href="{{ route('home') }}/#layanan">Desain UI &amp; UX Prototype</a></li>
                    @endforelse
                </ul>
            </div>

            <div class="footer-col">
                <h4>Tautan Perusahaan</h4>
                <ul>
                    <li><a href="{{ route('front.about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('front.porto') }}">Portofolio Karya</a></li>
                    <li><a href="{{ route('front.blog.index') }}">Artikel Blog</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <p>{!! nl2br(e($footer?->address ?? "Jl. Tamansari Hill Residen. Blok B01,\nKel. Mangunharjo, Kec. Tembalang,\nSemarang, Jawa Tengah")) !!}</p>
                <p style="margin-top: 1rem;"><strong>Email:</strong> {{ $footer?->email ?? 'halo@campus.web.id' }}</p>
                <p><strong>WhatsApp:</strong> <a href="{{ $footer?->whatsapp_url ?? 'https://wa.me/62816282136' }}" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: none;">{{ $footer?->phone ?? '+62 816 282 136' }}</a></p>
                @if($footer?->social_links)
                    <div class="footer-socials">
                        @foreach($footer->social_links as $label => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}" title="{{ $label }}" class="footer-social-link">
                                @switch($label)
                                    @case('Instagram')
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                        </svg>
                                        @break

                                    @case('TikTok')
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                        </svg>
                                        @break

                                    @case('YouTube')
                                        <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                        </svg>
                                        @break

                                    @case('LinkedIn')
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                        </svg>
                                        @break
                                @endswitch
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="footer-bottom">
            <p>{{ $footer?->copyright_text ?? '© ' . date('Y') . ' Campus Creative - Agensi Industri Kreatif & Media Sosial Semarang. All Rights Reserved.' }}</p>
        </div>
    </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.querySelector('.menu-toggle');
            const navMenu = document.getElementById('mainNav');

            if (toggleBtn && navMenu) {
                toggleBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = navMenu.classList.toggle('is-open');
                    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });

                // Tutup menu saat link diklik
                navMenu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        navMenu.classList.remove('is-open');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                    });
                });

                // Tutup menu saat klik di luar area menu
                document.addEventListener('click', function (e) {
                    if (!navMenu.contains(e.target) && !toggleBtn.contains(e.target)) {
                        navMenu.classList.remove('is-open');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    </script>
    @stack('scripts')

</body>
</html>