@extends('layouts.front')

@section('title', 'Jasa Agensi Digital | Campus Creative')  
@push('styles')
<style>
    /* ==========================================================================
       Variabel Warna (60% Putih, 20% Gelap, 20% Oranye) & Pengaturan Layout
       ========================================================================== */
    :root{ --color-dark-grey: #0f1115; --color-dark-card: #14171f; --color-orange: #ff6b00; --color-orange-hover: #e05e00; --color-orange-light: #fff5ee; --color-white: #ffffff; --color-white-off: #f8fafc; --color-grey-text: #475569; --color-grey-light: #94a3b8; --color-border: #e2e8f0; --max-width-canvas: 1440px;}

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, Helvetica, sans-serif; color: var(--color-dark-grey); background-color: var(--color-white); overflow-x: hidden; }
    .wide-container { max-width: var(--max-width-canvas); margin: 0 auto; padding: 0 40px; position: relative; z-index: 2; }
    .text-center { text-align: center; }
    .text-orange { color: var(--color-orange); }

    .cc-row { display: flex; flex-wrap: wrap; margin-left: -20px; margin-right: -20px; }
    .cc-col-4 { width: 33.333%; padding: 0 20px; margin-bottom: 30px; }
    .cc-col-6 { width: 50%; padding: 0 20px; margin-bottom: 30px; }
    .flex-align-center { align-items: center; }
    .display-flex-match { display: flex; flex-direction: column; height: 100%; }

    .heading-wrapper{ text-align: center; margin-bottom: 2rem;}

    /* ==========================================================================
       1. Hero Section (Dominasi Putih Bersih & Minimalis)
       ========================================================================== */    
    .hero-section { 
        background: radial-gradient(circle at 90% 10%, rgba(255, 107, 0, 0.06) 0%, transparent 60%), linear-gradient(135deg, #ffffff 40%, var(--color-white-off) 100%); 
        color: var(--color-dark-grey); 
        padding: 0.5rem 0 2.5rem 0; /* Jarak lega dari navbar atas */
        position: relative; 
        border-bottom: 1px solid var(--color-border); 
        overflow: hidden;
    }
    .hero-section::before { content: ""; position: absolute; top: -15%; right: -5%; width: 600px; height: 600px; background: radial-gradient(circle, rgba(255, 107, 0, 0.08) 0%, rgba(255, 107, 0, 0) 70%); border-radius: 50%; filter: blur(80px); z-index: 1; pointer-events: none; }
    .hero-section::after { content: ""; position: absolute; bottom: -20%; left: -10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(255, 107, 0, 0.04) 0%, rgba(255, 107, 0, 0) 70%); border-radius: 50%; filter: blur(90px); z-index: 1; pointer-events: none; }
    
    .hero-content h1 { font-size: 4.2rem; margin-bottom: 2rem; line-height: 1.15; color: var(--color-dark-grey); font-weight: 900; letter-spacing: -2px; }
    .hero-content h1 .text-orange { color: var(--color-orange); }
    .hero-content p { font-size: 1.3rem; margin-bottom: 3.5rem; color: var(--color-grey-text); line-height: 1.8; max-width: 620px; }
    
    .hero-buttons { display: flex; flex-wrap: wrap; gap: 15px; }
    .btn-cc { display: inline-block; padding: 18px 38px; font-weight: 700; border-radius: 14px; text-decoration: none; transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); font-size: 1.05rem; text-align: center; }
    
    .btn-cc-primary { background-color: var(--color-orange); color: var(--color-white); box-shadow: 0 10px 25px rgba(255, 107, 0, 0.2); }
    .btn-cc-primary:hover { background-color: var(--color-orange-hover); transform: translateY(-3px); box-shadow: 0 15px 30px rgba(255, 107, 0, 0.3); }
    
    .btn-cc.btn-cc-secondary { border: 2px solid var(--color-dark-grey); color: var(--color-dark-grey); background-color: transparent; }   
    .btn-cc.btn-cc-secondary:hover { background-color: var(--color-dark-grey); color: var(--color-white); transform: translateY(-3px); }

    /* Tampilan Default (Desktop) - Tanpa Frame */
    .hero-responsive { position: relative; margin-top: 0; }
    .hero-bg-wrapper img { width: 100%; height: auto; display: block }

    /* Slider Controls */
    .hero-slide-container { position: relative; width: 100%; }
    .hero-slide-item { display: none; animation: heroFadeIn 0.55s ease; }
    .hero-slide-item.active { display: block; }
    @keyframes heroFadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .hero-slider-controls { display: flex; align-items: center; justify-content: center; gap: 14px; padding-top: 1.5rem; position: relative; z-index: 5; }
    .hero-slider-dots { display: flex; align-items: center; gap: 8px; }
    .hero-dot { width: 10px; height: 10px; border-radius: 999px; background-color: #cbd5e1; cursor: pointer; transition: all 0.3s ease; }
    .hero-dot.active { width: 28px; background-color: var(--color-orange); }
    .hero-nav-arrow { width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--color-border); background: var(--color-white); color: var(--color-dark-grey); font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.25s ease; }
    .hero-nav-arrow:hover { background: var(--color-orange); color: var(--color-white); border-color: var(--color-orange); }

    /* Tampilan Mobile & Tablet */
    @media (max-width: 1000px) {
        .hero-section { padding: 4.5rem 0 3.5rem 0; }
        .hero-responsive { overflow: hidden; margin-top: 0; }
        .hero-content p { color: #050608; font-weight: 600; }
        .hero-responsive .hero-text-col { width: 100%; flex: 0 0 100%; max-width: 100%; position: relative; z-index: 2; }
        .hero-responsive .hero-bg-wrapper { position: absolute; inset: 0; width: 100%; max-width: 100%; z-index: 1; pointer-events: none; }
        .hero-responsive .hero-bg-wrapper img { width: 100%; height: 100%; object-fit: cover; object-position: center; border-radius: 0; opacity: var(--bg-opacity, 0.15); }
    }
    /* ==========================================================================
       2. Clients Brand Section (Clean White & Smooth Marquee)
       ========================================================================== */
    .clients-section { background-color: var(--color-white); padding: 6rem 0; border-bottom: 1px solid var(--color-border); overflow: hidden; width: 100%; margin: -3rem 0 -3rem 0 ;}
    .clients-section h3 { font-size: 1rem; text-transform: uppercase; letter-spacing: 3px; color: var(--color-grey-text); margin-bottom: 4rem; font-weight: 700; text-align: center; }
    /* Beri ruang atas agar tooltip tidak terpotong overflow: hidden */
    .marquee-container {padding-top: 40px;margin-top: -40px;}
   .clients-section{ background-color: var(--color-white); padding: 5rem 0; border-bottom: 1px solid var(--color-border); width: 100%;}

    .clients-section h3{ font-size: 1rem; text-transform: uppercase; letter-spacing: 3px; color: var(--color-grey-text); margin-bottom: 3rem; font-weight: 700; text-align: center;}

    .marquee-container{ width: 100%;}

    .marquee-track{ display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 24px; }

    .brand-item{ width: 210px; height: 95px; background: var(--color-white-off); border-radius: 18px; border: 1px solid var(--color-border); display: flex; align-items: center; justify-content: center; padding: 16px; margin: 0; transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);}
    .brand-item {position: relative;}
    .brand-item::after {content: attr(data-tooltip);position: absolute;bottom: calc(100% + 8px);left: 50%;transform: translateX(-50%) translateY(6px);background-color: var(--color-dark-grey);color: var(--color-white);border-bottom: 2px solid var(--color-orange);padding: 5px 12px;border-radius: 8px;font-size: 0.78rem;font-weight: 700;white-space: nowrap;box-shadow: 0 8px 20px rgba(15, 17, 21, 0.15);opacity: 0;pointer-events: none;transition: all 0.25s ease;z-index: 10;}
    .brand-item:hover::after {opacity: 1;transform: translateX(-50%) translateY(0);}
    .marquee-container::before, .marquee-container::after { content: ""; position: absolute; top: 0; width: 120px; height: 100%; z-index: 2; pointer-events: none; }
    .marquee-container:hover .marquee-track { animation-play-state: paused; }
    .brand-item { flex: 0 0 auto; width: 200px; height: 90px; background: var(--color-white-off); border-radius: 18px; border: 1px solid var(--color-border); display: inline-flex; align-items: center; justify-content: center; transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); padding: 15px; margin: 0 15px; }
    .brand-item:hover { border-color: var(--color-orange); background-color: var(--color-white); box-shadow: 0 15px 35px rgba(255, 107, 0, 0.08); transform: translateY(-4px); }
    .brand-item img {width: 100%;height: 100%;object-fit: contain;mix-blend-mode: multiply;filter: grayscale(100%);opacity: 0.7;transition: all 0.3s ease; }    
    .brand-item:hover img { filter: grayscale(0%); opacity: 1; transform: scale(1.05); }
    .brand-item-fallback { font-weight: 800; color: #94a3b8; font-size: 1.1rem; letter-spacing: 1.5px; }
    @keyframes scrollLeft { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

    /* ==========================================================================
       3. Why Us Section (Border Lebih Tegas & Hover Shadow Lebih Dalam)
       ========================================================================== */
    .section-header { margin-bottom: 4rem; }
    .section-header h2 { font-size: 3.2rem; font-weight: 900; color: var(--color-dark-grey); margin-bottom: 1.5rem; letter-spacing: -1.5px; line-height: 1.15; }
    .section-header p { color: var(--color-grey-text); font-size: 1.25rem; max-width: 700px; margin: 0 auto; line-height: 1.7; }
    .why-us-section { background-color: var(--color-white-off); padding: 9rem 0; position: relative; }
    .section-header-center{ text-align: center; max-width: 680px; margin: 0 auto 3rem auto;}

    .section-highlight{ position: relative; display: inline-block; font-size: 2rem; font-weight: 800; color: var(--color-dark-grey); letter-spacing: -1px; padding: 0 14px; margin-bottom: 0.75rem; z-index: 1;}

    /* Efek sapuan stabilo oranye lembut di separuh bagian bawah teks */
    .section-highlight::after{ content: ""; position: absolute; left: 0; right: 0; bottom: 4px; height: 38%; background-color: rgba(255, 107, 0, 0.22); border-radius: 6px 2px 8px 3px; transform: skewX(-8deg); z-index: -1;}

    /* Aksen titik oranye kecil di akhir kalimat judul */
    .section-highlight::before{ content: ""; position: absolute; right: 2px; bottom: 8px; width: 8px; height: 8px; background-color: var(--color-orange); border-radius: 50%;}
    .why-grid{ display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem;}

    .why-card{ background-color: var(--color-white); border: 1px solid var(--color-border); border-radius: 20px; padding: 2.25rem 2rem; position: relative; transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; box-shadow: 0 10px 30px rgba(15, 17, 21, 0.03);}

    /* Garis aksen oranye di tepi atas kartu */
    .why-card::before{ content: ""; position: absolute; top: -1px; left: 28px; width: 48px; height: 4px; background-color: var(--color-orange); border-radius: 0 0 6px 6px; transition: width 0.3s ease;}

    .why-card:hover{ transform: translateY(-6px); border-color: rgb(255, 106, 0); box-shadow: 0 18px 40px rgba(15, 17, 21, 0.07);}

    .why-card:hover::before{ width: 84px;}

    /* Kotak Ikon Hitam & Oranye */
    .why-icon{ width: 54px; height: 54px; background-color: var(--color-orange-light); color: var(--color-dark-grey); border-radius: 14px 6px 14px 6px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.35rem; border: 1px solid rgba(255, 107, 0, 0.2);}

    .why-card h3{ color: var(--color-dark-grey); font-size: 1.25rem; font-weight: 800; margin: 0 0 0.75rem 0; letter-spacing: -0.3px;}

    .why-card p{ color: var(--color-grey-text); font-size: 0.95rem; line-height: 1.7; margin: 0;}

    /* Responsif Tablet & Mobile */
    @media (max-width: 992px) {
        .why-us-section{ padding: 0; margin-top: 0;}
        .why-grid{ grid-template-columns: 1fr; gap: 1.5rem;}
    }

    /* ==========================================================================
       4. Tentang Section (20% Oranye Full - Creative Bold Block)
       ========================================================================== */
    .tentang-section{ background-color: var(--color-white-off); padding: 5.5rem 0; border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);}

    .tentang-section .wide-container{ width: 90%; max-width: 100rem; margin: 0 auto; background-color: var(--color-white); border: 1px solid var(--color-border); border-left: 6px solid var(--color-orange); border-radius: 20px; padding: 3.5rem 4rem; box-shadow: 0 15px 40px rgba(15, 17, 21, 0.04); position: relative; overflow: hidden;}

    /* Aksen dekoratif lingkaran lembut di pojok kanan atas container */
    .tentang-section .wide-container::after{ content: ""; position: absolute; top: -40px; right: -40px; width: 140px; height: 140px; background-color: var(--color-orange); border-radius: 50%; z-index: 0;}

    .tentang-section h2{ position: relative; display: inline-block; color: var(--color-dark-grey); font-size: 2rem; font-weight: 800; letter-spacing: -0.5px; margin: 0 0 1.25rem 0; z-index: 1;}

    /* Stabilo oranye solid di bawah judul agar selaras dengan section lain */
    .tentang-section h2::after{ content: ""; position: absolute; left: 0; right: 0; bottom: 6px; height: 5px; background-color: var(--color-orange); border-radius: 6px 2px 6px 2px; transform: skewX(-12deg); z-index: -1;}

    .tentang-section p{ position: relative; color: var(--color-grey-text); font-size: 1.08rem; line-height: 1.85; margin: 0; z-index: 1;}

    /* Responsif Tablet & Mobile */
    @media (max-width: 768px) {
        .tentang-section{ padding: 0; margin: 0;}
        .tentang-section .wide-container{ padding: 2.25rem 1.75rem; border-left-width: 5px;}
        .tentang-section h2{ font-size: 1.65rem;}
        .tentang-section p{ font-size: 0.98rem;}
    }
        /* ==========================================================================
       5. Layanan Section (Clean White Premium Cards)
       ========================================================================== */
    .layanan-section{ margin-top: 2.5rem; border-bottom: 1px solid var(--color-border); overflow: hidden; padding-bottom: 2.5rem;}
    .heading-wrapper{ text-align: center; margin-bottom: 0.75rem;}

    .highlight-title{ display: inline-block; color: var(--color-dark-grey); font-size: 2rem; font-weight: 800; letter-spacing: -0.5px; background: none; box-shadow: none; padding: 0; margin: 0;}
    .layanan-grid-container{ display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-top: 2.5rem;}
    .card-service-premium{ background-color: var(--color-white); border: 1px solid var(--color-border); border-radius: 20px; overflow: hidden; display: flex; flex-direction: column; height: 100%; transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; box-shadow: 0 10px 30px rgba(15, 17, 21, 0.04);}
    .card-service-premium:hover{ transform: translateY(-6px); border-color: var(--color-orange); box-shadow: 0 18px 40px rgba(255, 107, 0, 0.12);}
    .service-thumbnail-node{ width: 100%; height: 200px; background-color: var(--color-white-off); overflow: hidden; border-bottom: 1px solid var(--color-border);}
    .service-thumbnail-node img{ width: 100%; height: 100%; object-fit: cover; display: block;}
    .service-body-node{ padding: 1.75rem; display: flex; flex-direction: column; flex-grow: 1;}
    .service-body-node h3{ color: var(--color-dark-grey); font-size: 1.25rem; font-weight: 800; margin: 0 0 1rem 0;}
    .service-body-node ul{ list-style: none; padding: 0; margin: 0 0 1.5rem 0; flex-grow: 1;}
    .service-body-node ul li{ position: relative; padding-left: 1.35rem; margin-bottom: 0.6rem; font-size: 0.92rem; color: var(--color-grey-text);}

    /* Centang oranye otomatis di setiap poin fitur */
    .service-body-node ul li::before{ content: "✓"; position: absolute; left: 0; color: var(--color-orange); font-weight: 800;}
    .service-pricing-node{ margin-bottom: 1.25rem; padding-top: 1rem; border-top: 1px dashed var(--color-border);}
    .price-strike-val{ display: block; font-size: 0.85rem; color: var(--color-grey-light); text-decoration: none;}
    .price-final-val{ font-size: 1.25rem; font-weight: 900; color: var(--color-dark-grey);}
    .price-final-val.price-highlight{ color: var(--color-orange);}
    .btn-cc-outline{ display: block; text-align: center; padding: 12px 20px; border: 2px solid var(--color-dark-grey); color: var(--color-dark-grey); border-radius: 12px; font-weight: 700; font-size: 0.92rem; text-decoration: none; transition: all 0.3s ease;}
    .btn-cc-outline:hover{ background-color: var(--color-orange); border-color: var(--color-orange); color: var(--color-white);}

    @media (max-width: 992px) {
        .layanan-section{ padding: auto; margin: auto;}
        .layanan-grid-container{ grid-template-columns: 1fr;} 
    }
    /* ==========================================================================
       6. Portofolio Section (20% Gelap Elegan dengan Gradasi Halus)
       ========================================================================== */
    .portofolio-section{ margin-top: 2.5rem;}
    .porto-grid-container{ display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-top: 2.5rem;}
    .card-portfolio-modern{ display: block; background-color: #161922; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 18px; overflow: hidden; text-decoration: none; transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;}
    .portfolio-screen-dump{ position: relative; width: 100%; aspect-ratio: 4 / 3; overflow: hidden;}
    .porto-play-badge{ position: absolute; bottom: 14px; right: 14px; width: 38px; height: 38px; border-radius: 50%; background-color: var(--color-orange); color: var(--color-white); display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 16px rgba(0, 0, 0, 0.35); transition: transform 0.3s ease, background-color 0.3s ease; z-index: 2;}
    .card-portfolio-modern:hover .porto-play-badge{ transform: scale(1.1); background-color: var(--color-orange-hover);}
    .portfolio-screen-dump img{ width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.4s ease;}
    .card-portfolio-modern:hover .portfolio-screen-dump img{ transform: scale(1.04);}
    .portfolio-meta-body{ padding: 1.35rem 1.5rem;}
    .portfolio-meta-body h4{ color: var(--color-white); font-size: 1.12rem; font-weight: 700; margin: 0 0 0.35rem 0;}
    .portfolio-meta-body p{ color: var(--color-orange); font-size: 0.88rem; font-weight: 600; margin: 0;}
    .porto-action-wrapper{ text-align: center; margin-top: 3rem;}
    .btn-cc{ display: inline-flex; align-items: center; justify-content: center; padding: 14px 32px; border-radius: 12px; font-size: 0.95rem; font-weight: 700; text-decoration: none; cursor: pointer; border: none; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);}
    .btn-cc-primary{ background-color: var(--color-orange); color: var(--color-white); box-shadow: 0 10px 25px rgba(255, 107, 0, 0.28);}
    .btn-cc-primary:hover {background-color: var(--color-orange-hover); /* #e05e00 */color: var(--color-white);transform: translateY(-3px);box-shadow: 0 14px 30px rgba(255, 107, 0, 0.38);}
    
    @media (max-width: 992px) {
        .porto-grid-container {grid-template-columns: 1fr;gap: 1.5rem;}
    }
    /* ==========================================================================
       7. Testimoni Section (Clean White Soft Shadow Cards)
       ========================================================================== */
    .testimoni-section { background-color: var(--color-white-off); padding: 9rem 0; }
    .testimoni-grid-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; margin: 0 auto; justify-content: center; }
    .testimoni-box-card { background: var(--color-white); padding: 3.5rem 3rem; border-radius: 28px; box-shadow: 0 10px 30px rgba(15, 17, 21, 0.02); border: 1px solid var(--color-border); display: flex; flex-direction: column; transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); height: 100%; }
    .testimoni-box-card:hover { transform: translateY(-8px); box-shadow: 0 30px 60px rgba(15, 17, 21, 0.06); border-color: rgba(255, 107, 0, 0.3); }
    .quote-mark { font-size: 4rem; line-height: 1; color: var(--color-orange); display: block; margin-bottom: 1rem; font-family: serif; font-weight: bold; }
    .testimoni-quote { font-size: 1.15rem; color: var(--color-dark-grey); line-height: 1.7; font-weight: 500; margin-bottom: 2.5rem; flex-grow: 1; font-style: italic; }
    .testimoni-author-wrapper { display: flex; align-items: center; gap: 16px; border-top: 1px solid var(--color-border); padding-top: 1.5rem; }
    .testimoni-avatar { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid var(--color-white); box-shadow: 0 4px 12px rgba(15, 17, 21, 0.1); }
    .testimoni-avatar-placeholder { width: 60px; height: 60px; border-radius: 50%; background: var(--color-orange); display: flex; align-items: center; justify-content: center; color: var(--color-white); font-weight: 900; font-size: 1.4rem; box-shadow: 0 4px 15px rgba(255, 107, 0, 0.3); }
    .author-info-node { display: flex; flex-direction: column; }
    .author-info-node .name { font-weight: 800; font-size: 1.15rem; color: var(--color-dark-grey); margin-bottom: 0.2rem; }
    .author-info-node .role { font-size: 0.9rem; color: var(--color-grey-text); font-weight: 600; }

    /* ==========================================================================
       8. Blog / Artikel Section (Clean Modern Editorial Cards)
       ========================================================================== */
    .blog-section { background-color: var(--color-white); padding: 9rem 0; }
    .card-blog-editorial { background: var(--color-white); border-radius: 28px; overflow: hidden; border: 1px solid var(--color-border); box-shadow: 0 10px 30px rgba(15, 17, 21, 0.02); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
    .card-blog-editorial:hover { transform: translateY(-8px); box-shadow: 0 30px 60px rgba(15, 17, 21, 0.06); border-color: rgba(255, 107, 0, 0.3); }
    .editorial-img-node { height: 240px; background-color: var(--color-white-off); display: flex; align-items: center; justify-content: center; color: var(--color-grey-light); font-weight: 700; font-size: 0.95rem; letter-spacing: 1px; border-bottom: 1px solid var(--color-border); overflow: hidden; }
    .editorial-img-node img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1); }
    .card-blog-editorial:hover .editorial-img-node img { transform: scale(1.06); }
    .editorial-body-node { padding: 2.5rem; }
    .editorial-time-meta { font-size: 0.9rem; color: var(--color-grey-text); margin-bottom: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
    .editorial-body-node h4 { font-size: 1.4rem; line-height: 1.45; font-weight: 800; letter-spacing: -0.5px; }
    .editorial-body-node h4 a { color: var(--color-dark-grey); text-decoration: none; transition: color 0.2s; }
    .editorial-body-node h4 a:hover { color: var(--color-orange); }
    .blog-excerpt {padding-top: 1rem; font-size: 0.95rem;color: var(--color-grey-light);line-height: 1.6;margin-bottom: 1.5rem;flex-grow: 1;display: -webkit-box;line-clamp: 2; /* Maksimal 3 baris */-webkit-box-orient: vertical;overflow: hidden;}

    /* ==========================================================================
       9. CTA Section (20% Gelap Elegan penutup yang kuat)
       ========================================================================== */
    .cta-section { background: linear-gradient(180deg, #161922 0%, #050608 100%); color: var(--color-white); padding: 10rem 0; text-align: center; position: relative; overflow: hidden; }
    .cta-section h2 { font-size: 3.8rem; margin-bottom: 2rem; color: var(--color-white); font-weight: 900; letter-spacing: -2px; }
    .cta-section p { color: var(--color-grey-light); font-size: 1.35rem; line-height: 1.8; max-width: 800px; margin: 0 auto 4.5rem auto; }
    .btn-cta-max { display: inline-block; background: var(--color-orange); color: var(--color-white); padding: 22px 55px; border-radius: 16px; text-decoration: none; font-weight: 800; font-size: 1.15rem; transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); box-shadow: 0 15px 35px rgba(255, 107, 0, 0.3); }
    .btn-cta-max:hover { background: var(--color-orange-hover); transform: translateY(-4px); box-shadow: 0 25px 50px rgba(255, 107, 0, 0.45); }

    /* Responsivitas */
    @media (max-width: 1200px) { .hero-content h1 { font-size: 3.5rem; } }
    @media (max-width: 992px) {
        .wide-container { padding: 0 24px; }
        .cc-col-6 { width: 100%; margin-bottom: 30px; }
        .hero-slide-container { min-height: auto; }
        .hero-slide-item { position: relative; opacity: 1; visibility: visible; display: none; }
        .hero-slide-item.active { display: block; }
        .hero-content { text-align: center; padding-right: 0; margin-bottom: 4rem; }
        .hero-content p { margin-left: auto; margin-right: auto; }
        .hero-buttons { justify-content: center; }
        .hero-window-mockup { height: 400px; }
    }
    @media (max-width: 768px) {
        .hero-section, .clients-section, .why-us-section, .tentang-section, .layanan-section, .portofolio-section, .testimoni-section, .blog-section, .cta-section { padding: 6rem 0; }
        .cc-col-4, .cc-col-6 { width: 100%; padding: 0; margin-bottom: 30px; }
        .cc-row { margin-left: 0; margin-right: 0; }
        .hero-content h1 { font-size: 2.8rem; letter-spacing: -1px; }
        .section-header h2, .tentang-section h2, .cta-section h2 { font-size: 2.4rem; letter-spacing: -1px; }
        .card-modern-why, .service-body-node, .editorial-body-node, .testimoni-box-card { padding: 2.5rem 2rem; }
        .testimoni-quote { font-size: 1.05rem; }
        .hero-window-mockup { height: 300px; }
    }
</style>
@endpush

@section('content')
    <section class="hero-section">
        <div class="wide-container">
            @if(isset($heroes) && count($heroes) > 0)
                <div class="hero-slide-container" id="hero-slider-main">
                    @foreach($heroes as $index => $hero)
                        <div class="hero-slide-item {{ $index == 0 ? 'active' : '' }}">
                            <div class="cc-row flex-align-center hero-responsive" style="--bg-opacity: 0.15;">
                                <div class="cc-col-6 hero-text-col">
                                    <div class="hero-content">
                                        <h1>{{ $hero->title ?: 'Agensi Industri Kreatif Profesional' }}</h1>
                                        <p>{{ $hero->subtitle ?: 'Campus Creative hadir untuk mendigitalisasi bisnis Anda. Kami mengelola operasional digital, hingga mengoptimasi jangkauan.' }}</p>
                                        <div class="hero-buttons">
                                            <a href="{{ $hero->button_url ?: 'https://wa.me/62816282136' }}" class="btn-cc btn-cc-primary" target="_blank" rel="noopener noreferrer">
                                                {{ $hero->button_text ?: 'Hubungi Kami' }}
                                            </a>
                                            <a href="{{ route('home') }}/#layanan" class="btn-cc btn-cc-secondary">Lihat Layanan</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="cc-col-6 hero-bg-wrapper">
                                    <img src="{{ asset('storage/' . $hero->image) }}" alt="{{ $hero->title ?: 'Hero Campus Creative' }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if(count($heroes) > 1)
                    <div class="hero-slider-controls">
                        <button type="button" class="hero-nav-arrow" onclick="prevSlide()" aria-label="Slide Sebelumnya">&#10094;</button>
                        <div class="hero-slider-dots">
                            @foreach($heroes as $index => $hero)
                                <div class="hero-dot {{ $index == 0 ? 'active' : '' }}" onclick="goToSlide({{ $index }})"></div>
                            @endforeach
                        </div>
                        <button type="button" class="hero-nav-arrow" onclick="nextSlide()" aria-label="Slide Berikutnya">&#10095;</button>
                    </div>
                @endif
            @else
                <div class="cc-row flex-align-center hero-responsive" style="--bg-opacity: 0.15;">
                    <div class="cc-col-6 hero-text-col">
                        <div class="hero-content">
                            <h1>Agensi Industri Kreatif Profesional <span class="text-orange">Semarang</span></h1>
                            <p>Campus Creative hadir membantu individu, komunitas, dan perusahaan membangun identitas yang kuat melalui layanan kreatif terintegrasi. Mulai dari branding, desain grafis, produksi konten, hingga komunikasi visual.</p>
                            <div class="hero-buttons">
                                <a href="https://wa.me/62816282136" class="btn-cc btn-cc-primary" target="_blank" rel="noopener noreferrer">Hubungi Kami</a>
                                <a href="{{ route('home') }}/#layanan" class="btn-cc btn-cc-secondary">Lihat Layanan</a>
                            </div>
                        </div>
                    </div>
                    <div class="cc-col-6 hero-bg-wrapper">
                        <img src="{{ asset('assets/img/banner.png') }}" alt="Banner Campus Creative">
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section id="clients" class="clients-section">
        <div class="wide-container">
            <h3>Dipercaya Oleh Berbagai Bisnis</h3>
            <div class="marquee-container">
                <div class="marquee-track">
                    @if(isset($clients) && count($clients) > 0)
                        @foreach($clients as $client)
                            <div class="brand-item" data-tooltip="{{ $client->name }}"><img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}"></div>
                        @endforeach
                    @else
                        <div class="brand-item"><img src="{{ asset('assets/img/logo.png') }}" alt="KLIEN 1"></div>
                        <div class="brand-item"><span class="brand-item-fallback">KLIEN 2</span></div>
                        <div class="brand-item"><img src="{{ asset('assets/img/logo.png') }}" alt="KLIEN 2"></div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section id="why-us" class="why-us-section">
        <div class="wide-container">
            <div class="section-header-center">
                <h2 class="section-highlight">Mengapa Memilih Kami?</h2>
                <p>Kami menggabungkan kreativitas visual dan strategi digital yang terukur.</p>
            </div>
            <div class="why-grid">
            <!-- Kartu 1 -->
            <div class="why-card">
                <div class="why-icon">
                    <!-- Ikon Creative Spark / Ide Visual -->
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                        <circle cx="12" cy="12" r="3" fill="#ff6b00" stroke="none"/>
                    </svg>
                </div>
                <h3>Tim Kreatif Berpengalaman</h3>
                <p>Ditangani langsung oleh desainer grafis, videografer, dan social media strategist yang paham tren visual terkini untuk membangun karakter brand yang kuat.</p>
            </div>

            <!-- Kartu 2 -->
            <div class="why-card">
                <div class="why-icon">
                    <!-- Ikon Analitik & Engagement -->
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"/>
                        <line x1="12" y1="20" x2="12" y2="4"/>
                        <line x1="6" y1="20" x2="6" y2="14"/>
                        <circle cx="12" cy="4" r="2.5" fill="#ff6b00" stroke="none"/>
                    </svg>
                </div>
                <h3>Strategi Berbasis Data</h3>
                <p>Setiap konten dirancang dengan riset audiens yang matang serta laporan insight performa bulanan yang transparan untuk meningkatkan reach dan engagement.</p>
            </div>

            <!-- Kartu 3 -->
            <div class="why-card">
                <div class="why-icon">
                    <!-- Ikon Produksi Terintegrasi & Konsisten -->
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="3" width="20" height="14" rx="3"/>
                        <polygon points="10 7 15 10 10 13 10 7" fill="#ff6b00" stroke="none"/>
                        <line x1="8" y1="21" x2="16" y2="21"/>
                        <line x1="12" y1="17" x2="12" y2="21"/>
                    </svg>
                </div>
                <h3>Produksi Konten Terintegrasi</h3>
                <p>Mulai dari perencanaan ide, pemotretan produk, produksi video pendek, hingga manajemen jadwal unggahan dan pendampingan kampanye secara berkelanjutan.</p>
            </div>
        </div>
        </div>
    </section>

    <section id="tentang" class="tentang-section">
        <div class="wide-container">
            <h2>Kenali Campus Creative</h2>
            <p>Sebagai mitra agensi digital Semarang yang berpengalaman, kami hadir untuk mengakselerasi bisnis Anda melalui Jasa Pengelolaan Sosial Media strategis berbasis data analitik; serta Pembuatan Konten Digital sinematik berkualitas tinggi. Kami sepenuhnya mengambil alih kendali kompleksitas teknologi dan manajemen konten, agar Anda bisa tetap fokus membesarkan skala bisnis utama Anda.</p>
        </div>
    </section>

    <section id="layanan" class="layanan-section">
        <div class="wide-container">
            <div class="section-header text-center">
                <div class="heading-wrapper"><h2 class="highlight-title">Layanan Utama Kami</h2></div>
                <p>Solusi kreatif terintegrasi mulai dari manajemen media sosial, desain visual, produksi konten, hingga UI/UX digital untuk mengakselerasi brand Anda.</p>
            </div>
            
            <div class="layanan-grid-container">
                @if(isset($services) && count($services) > 0)
                    {{-- MODE DINAMIS (Otomatis aktif jika data di database sudah diisi) --}}
                    @foreach($services as $service)
                        <div class="layanan-grid-item">
                            <div class="card-service-premium">
                                <div class="service-thumbnail-node">
                                    <img src="{{ asset('storage/' . $service->thumbnail) }}" alt="{{ $service->title }}">
                                </div>
                                <div class="service-body-node">
                                    <h3>{{ $service->title }}</h3>
                                    <ul>
                                        @php
                                            $features = array_filter(explode("\n", str_replace("\r", "", $service->features)));
                                        @endphp
                                        @foreach($features as $feature)
                                            <li>{{ trim($feature) }}</li>
                                        @endforeach
                                    </ul>
                                    <div class="service-pricing-node">
                                        <span class="price-strike-val">Mulai dari</span>
                                        <span class="price-final-val price-highlight">Rp {{ $service->price }} ,-</span>
                                    </div>
                                    <a href="{{ $service->button_url ?: route('front.service.show', $service->slug) }}" class="btn-cc-outline">Lihat Detail Paket</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    {{-- MODE STATIS (Diambil dari Katalog Halaman 4–7, struktur identik dengan mode dinamis) --}}

                    <!-- 1. Social Media Management (Halaman 7) -->
                    <div class="layanan-grid-item">
                        <div class="card-service-premium">
                            <div class="service-thumbnail-node">
                                <img src="{{ asset('assets/img/layanan/medsos.png') }}" alt="Social Media Management">
                            </div>
                            <div class="service-body-node">
                                <h3>Social Media Management</h3>
                                <ul>
                                    <li>Konten Feed, Carousel & Video Reels</li>
                                    <li>Free Caption Copywriting & Optimasi Hashtag</li>
                                    <li>Konsep Ide & Free Content Planner</li>
                                    <li>Free Admin Posting Terjadwal & Report Bulanan</li>
                                </ul>
                                <div class="service-pricing-node">
                                    <span class="price-strike-val">Mulai dari</span>
                                    <span class="price-final-val price-highlight">Rp 750.000</span>
                                </div>
                                <a href="https://wa.me/62816282136?text=Halo%20Campus%20Creative,%20saya%20tertarik%20dengan%20layanan%20Social%20Media%20Management" class="btn-cc-outline" target="_blank">Lihat Detail Paket</a>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Desain Feed Instagram (Halaman 6) -->
                    <div class="layanan-grid-item">
                        <div class="card-service-premium">
                            <div class="service-thumbnail-node">
                                <img src="{{ asset('assets/img/layanan/feed.png') }}" alt="Desain Feed Instagram">
                            </div>
                            <div class="service-body-node">
                                <h3>Desain Feed Instagram</h3>
                                <ul>
                                    <li>Pilihan 21, 33 hingga 42 Desain Feed</li>
                                    <li>Free Desain Story Instagram (1–10 Desain)</li>
                                    <li>Konsep Ide Visual Sesuai Permintaan</li>
                                    <li>Revisi Desain Minor & Garansi Desain</li>
                                </ul>
                                <div class="service-pricing-node">
                                    <span class="price-strike-val">Mulai dari</span>
                                    <span class="price-final-val price-highlight">Rp 750.000</span>
                                </div>
                                <a href="https://wa.me/62816282136?text=Halo%20Campus%20Creative,%20saya%20tertarik%20dengan%20paket%20Desain%20Feed%20Instagram" class="btn-cc-outline" target="_blank">Lihat Detail Paket</a>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Branding Kit (Halaman 5) -->
                    <div class="layanan-grid-item">
                        <div class="card-service-premium">
                            <div class="service-thumbnail-node">
                                <img src="{{ asset('assets/img/layanan/brandkit.png') }}" alt="Branding Kit">
                            </div>
                            <div class="service-body-node">
                                <h3>Branding Kit</h3>
                                <ul>
                                    <li>Simple Brief & Konsep Identitas Brand</li>
                                    <li>Perancangan Logo Utama & Mockup Design</li>
                                    <li>Buku Panduan Brand (Brand Guidelines)</li>
                                    <li>Desain Kartu Nama (Business Card)</li>
                                </ul>
                                <div class="service-pricing-node">
                                    <span class="price-strike-val">Mulai dari</span>
                                    <span class="price-final-val price-highlight">Rp 1.500.000</span>
                                </div>
                                <a href="https://wa.me/62816282136?text=Halo%20Campus%20Creative,%20saya%20tertarik%20dengan%20layanan%20Branding%20Kit" class="btn-cc-outline" target="_blank">Lihat Detail Paket</a>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Photography & Videography (Halaman 5) -->
                    <div class="layanan-grid-item">
                        <div class="card-service-premium">
                            <div class="service-thumbnail-node">
                                <img src="{{ asset('assets/img/layanan/video.png') }}" alt="Photography & Videography">
                            </div>
                            <div class="service-body-node">
                                <h3>Photography & Videography</h3>
                                <ul>
                                    <li>Foto Produk & Foto Katalog Komersial</li>
                                    <li>Foto Dokumentasi Event & Aktivitas Brand</li>
                                    <li>Produksi Video Dokumentasi Profesional</li>
                                    <li>Pembuatan Video Profil Perusahaan / UMKM</li>
                                </ul>
                                <div class="service-pricing-node">
                                    <span class="price-strike-val">Mulai dari</span>
                                    <span class="price-final-val price-highlight">Rp 500.000</span>
                                </div>
                                <a href="https://wa.me/62816282136?text=Halo%20Campus%20Creative,%20saya%20tertarik%20dengan%20layanan%20Photography%20%26%20Videography" class="btn-cc-outline" target="_blank">Lihat Detail Paket</a>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Editing Video (Halaman 4) -->
                    <div class="layanan-grid-item">
                        <div class="card-service-premium">
                            <div class="service-thumbnail-node">
                                <img src="{{ asset('assets/img/layanan/editing.png') }}" alt="Editing Video">
                            </div>
                            <div class="service-body-node">
                                <h3>Editing Video</h3>
                                <ul>
                                    <li>Editing Video Pendek (Instagram Reels / TikTok)</li>
                                    <li>Editing Video Panjang (YouTube / Konten Edukasi)</li>
                                    <li>Editing Video Profil Bisnis & Promosi</li>
                                    <li>Color Grading, Transisi & Audio Sync</li>
                                </ul>
                                <div class="service-pricing-node">
                                    <span class="price-strike-val">Mulai dari</span>
                                    <span class="price-final-val price-highlight">Rp 1.000.000</span>
                                </div>
                                <a href="https://wa.me/62816282136?text=Halo%20Campus%20Creative,%20saya%20tertarik%20dengan%20layanan%20Editing%20Video" class="btn-cc-outline" target="_blank">Lihat Detail Paket</a>
                            </div>
                        </div>
                    </div>

                    <!-- 6. Desain UI & UX Prototype (Halaman 4) -->
                    <div class="layanan-grid-item">
                        <div class="card-service-premium">
                            <div class="service-thumbnail-node">
                                <img src="{{ asset('assets/img/layanan/uiux.png') }}" alt="Desain UI & UX Prototype">
                            </div>
                            <div class="service-body-node">
                                <h3>Desain UI & UX Prototype</h3>
                                <ul>
                                    <li>Desain Responsif Desktop & Mobile (Figma)</li>
                                    <li>Riset User Persona & Analisis Kompetitor</li>
                                    <li>Interactive Prototype Siap Uji Coba</li>
                                    <li>Pilihan Paket Starter hingga Premium</li>
                                </ul>
                                <div class="service-pricing-node">
                                    <span class="price-strike-val">Mulai dari</span>
                                    <span class="price-final-val price-highlight">Rp 500.000</span>
                                </div>
                                <a href="https://wa.me/62816282136?text=Halo%20Campus%20Creative,%20saya%20tertarik%20dengan%20layanan%20Desain%20UI%20%26%20UX" class="btn-cc-outline" target="_blank">Lihat Detail Paket</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
    <section id="portofolio" class="portofolio-section">
        <div class="wide-container">
            <div class="section-header text-center">
                <h2>Karya Terbaik Kami</h2>
                <p>Eksplorasi karya kreatif mulai dari manajemen feed media sosial, produksi video pendek, hingga identitas visual brand yang berkarakter.</p>
            </div>
            
            <div class="porto-grid-container">
                @if(isset($portfolios) && count($portfolios) > 0)
                    {{-- MODE DINAMIS (Otomatis aktif jika data di database sudah diisi) --}}
                    @foreach($portfolios as $portfolio)
                        @php
                            $isVideo = \Illuminate\Support\Str::startsWith($portfolio->image, ['http://', 'https://']);
                            $thumbSrc = $isVideo ? $portfolio->image : asset('storage/' . $portfolio->image);
                        @endphp
                        <div class="porto-grid-item">
                            <a href="{{ $portfolio->link ?: 'https://campus.web.id' }}" target="_blank" rel="noopener noreferrer" class="card-portfolio-modern">
                                <div class="portfolio-screen-dump">
                                    <img src="{{ $thumbSrc }}" alt="{{ $portfolio->title }}" data-fallback="{{ asset('assets/img/dumb.jpg') }}"onerror="this.onerror=null;this.src=this.dataset.fallback;">
                                    @if($isVideo)
                                        <span class="porto-play-badge" aria-hidden="true" title="Putar Video">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                                <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                                <div class="portfolio-meta-body">
                                    <h4>{{ $portfolio->title }}</h4>
                                    <p>{{ $portfolio->category }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    {{-- MODE STATIS (3 Video Google Drive dengan Thumbnail Otomatis & Fallback) --}}
                    
                    <!-- Karya 1: HOMI -->
                    <div class="porto-grid-item">
                        <a href="https://drive.google.com/file/d/14ubtzVhmMzDeJzszijdGMeFbbiD7Ec5q/view?usp=drive_link" target="_blank" rel="noopener noreferrer" class="card-portfolio-modern">
                            <div class="portfolio-screen-dump">
                                <img
                                    src="https://drive.google.com/thumbnail?id=14ubtzVhmMzDeJzszijdGMeFbbiD7Ec5q&sz=w1000"
                                    alt="HOMI — Video Promosi & Konten Kreatif"
                                    loading="lazy"
                                    data-fallback="{{ asset('assets/img/dumb.jpg') }}"onerror="this.onerror=null;this.src=this.dataset.fallback;">
                                >
                                <span class="porto-play-badge" aria-hidden="true" title="Putar Video">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                    </svg>
                                </span>
                            </div>
                            <div class="portfolio-meta-body">
                                <h4>HOMI — Video Promosi &amp; Konten Kreatif</h4>
                                <p>Editing Video</p>
                            </div>
                        </a>
                    </div>

                    <!-- Karya 2: RUMI -->
                    <div class="porto-grid-item">
                        <a href="https://drive.google.com/file/d/1WYI8Ze8cIDpvgS5ZRBI_DVyxj9vRy2TB/view?usp=drive_link" target="_blank" rel="noopener noreferrer" class="card-portfolio-modern">
                            <div class="portfolio-screen-dump">
                                <img
                                    src="https://drive.google.com/thumbnail?id=1WYI8Ze8cIDpvgS5ZRBI_DVyxj9vRy2TB&sz=w1000"
                                    alt="RUMI — Video Branding & Kampanye Visual"
                                    loading="lazy"
                                    data-fallback="{{ asset('assets/img/dumb.jpg') }}"onerror="this.onerror=null;this.src=this.dataset.fallback;">
                                >
                                <span class="porto-play-badge" aria-hidden="true" title="Putar Video">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                    </svg>
                                </span>
                            </div>
                            <div class="portfolio-meta-body">
                                <h4>RUMI — Video Branding &amp; Kampanye Visual</h4>
                                <p>Editing Video</p>
                            </div>
                        </a>
                    </div>

                    <!-- Karya 3: WE GYM -->
                    <div class="porto-grid-item">
                        <a href="https://drive.google.com/file/d/1snamvID5RktUiBSYyc0YK4H--1qf5lNi/view?usp=sharing" target="_blank" rel="noopener noreferrer" class="card-portfolio-modern">
                            <div class="portfolio-screen-dump">
                                <img
                                    src="https://drive.google.com/thumbnail?id=1snamvID5RktUiBSYyc0YK4H--1qf5lNi&sz=w1000"
                                    alt="WE GYM — Video Workout & Reels (Back Day)"
                                    loading="lazy"
                                    data-fallback="{{ asset('assets/img/dumb.jpg') }}"onerror="this.onerror=null;this.src=this.dataset.fallback;">
                                >
                                <span class="porto-play-badge" aria-hidden="true" title="Putar Video">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                        <polygon points="6 4 20 12 6 20 6 4"></polygon>
                                    </svg>
                                </span>
                            </div>
                            <div class="portfolio-meta-body">
                                <h4>WE GYM — Video Workout &amp; Reels (Back Day)</h4>
                                <p>Editing Video</p>
                            </div>
                        </a>
                    </div>
                @endif
            </div>
            <div class="porto-action-wrapper">
                <a href="{{ route('front.porto') }}" class="btn-cc btn-cc-primary">Lihat Seluruh Karya</a>
            </div>
        </div>
    </section>

    <section id="testimoni" class="testimoni-section">
        <div class="wide-container">
            <div class="section-header text-center">
                <div class="heading-wrapper"><h2 class="highlight-title">Apa Kata Klien Kami?</h2></div>
                <p>Validasi nyata kepuasan mitra korporasi atas kapabilitas pengerjaan teknis dari tim Campus Creative.</p>
            </div>
            
            <div class="testimoni-grid-container">
                @if(isset($testimonials) && count($testimonials) > 0)
                    @foreach($testimonials as $testi)
                        <div class="testimoni-box-card">
                            <span class="quote-mark">“</span>
                            <blockquote class="testimoni-quote">"{{ $testi->review }}"</blockquote>
                            <div class="testimoni-author-wrapper">
                                @if($testi->photo)
                                    <img src="{{ asset('storage/' . $testi->photo) }}" alt="{{ $testi->name }}" class="testimoni-avatar">
                                @else
                                    <div class="testimoni-avatar-placeholder">{{ strtoupper(substr($testi->name, 0, 1)) }}</div>
                                @endif
                                <div class="author-info-node">
                                    <div class="name">{{ $testi->name }}</div>
                                    <div class="role">{{ $testi->instansi }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="testimoni-box-card">
                        <span class="quote-mark">“</span>
                        <blockquote class="testimoni-quote">"Transformasi identitas dan komunikasi visual bersama Campus Creative melampaui ekspektasi kami. Setiap materi kreatif dirancang dengan detail yang kuat, menghasilkan citra brand yang lebih profesional, konsisten, dan mudah dikenali oleh audiens."</blockquote>
                        <div class="testimoni-author-wrapper">
                            <div class="testimoni-avatar-placeholder">B</div>
                            <div class="author-info-node">
                                <div class="name">Budi Santoso</div>
                                <div class="role">CEO PT. Solusi Maju Bersama</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
    <section id="blog" class="blog-section">
    <div class="wide-container">
        <div class="section-header text-center">
            <div class="heading-wrapper"><h2 class="highlight-title">Artikel &amp; Wawasan Terbaru</h2></div>
            <p>Kumpulan studi kasus, analisis teknologi, dan panduan praktis pengelolaan ekosistem digital bisnis.</p>
        </div>

        <div class="blog-grid cc-row">
            @forelse($latestPosts as $post)
                @php
                    $thumbUrl = $post->featured_image
                        ? asset('storage/' . $post->featured_image)
                        : asset('assets/img/tentang-bg.jpg');
                        $rawExcerpt = $post->excerpt ?: strip_tags($post->content);
                        $excerptText = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $rawExcerpt)), 90);
                @endphp

                <div class="cc-col-4">
                    <div class="card-blog-editorial display-flex-match">
                        <div class="editorial-img-node">
                            <a href="{{ route('front.blog.show', $post->slug) }}">
                                <img src="{{ $thumbUrl }}"
                                     alt="{{ $post->title }}"
                                     data-fallback="{{ asset('assets/img/dumb.jpg') }}"onerror="this.onerror=null;this.src=this.dataset.fallback;">
                            </a>
                        </div>

                        <div class="editorial-body-node">
                            <div class="editorial-time-meta">
                                {{ $post->created_at->translatedFormat('d F Y') }}
                                @if($post->category)
                                    &bull; {{ $post->category->name }}
                                @endif
                            </div>

                            <h4>
                                <a href="{{ route('front.blog.show', $post->slug) }}">
                                    {{ $post->title }}
                                </a>
                            </h4>
                            <p class="blog-excerpt">{{ $excerptText }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="cc-col-12" style="text-align: center; padding: 2rem 0; color: #777;">
                    <p>Belum ada artikel terbaru yang diterbitkan.</p>
                </div>
            @endforelse
        </div>
    </div>
    </section>

    <section id="cta" class="cta-section">
        <div class="wide-container text-center">
            <h2>Siap Membuat Brand Anda Lebih Menonjol di Media Sosial?</h2>
            <p>Konsultasikan strategi konten, desain feed Instagram, hingga kebutuhan branding bisnis Anda bersama tim kreatif Campus Creative Semarang.</p>
            <a href="https://wa.me/62816282136?text=Halo%20Campus%20Creative,%20saya%20ingin%20konsultasi%20mengenai%20kebutuhan%20kreatif%20dan%20media%20sosial%20brand%20saya" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                Konsultasi Gratis Sekarang
            </a>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide-item');
            const dots = document.querySelectorAll('.hero-dot');
            
            if (slides.length <= 1) return; 
            
            let currentSlide = 0;
            const slideCount = slides.length;
            let slideInterval;

            function showSlide(index) {
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));

                slides[index].classList.add('active');
                if (dots[index]) dots[index].classList.add('active');
                
                currentSlide = index;
            }

            window.nextSlide = function() {
                let next = (currentSlide + 1) % slideCount;
                showSlide(next);
                resetInterval();
            };

            window.prevSlide = function() {
                let prev = (currentSlide - 1 + slideCount) % slideCount;
                showSlide(prev);
                resetInterval();
            };

            window.goToSlide = function(index) {
                showSlide(index);
                resetInterval();
            };

            function resetInterval() {
                clearInterval(slideInterval);
                slideInterval = setInterval(function() {
                    let next = (currentSlide + 1) % slideCount;
                    showSlide(next);
                }, 5000); 
            }

            resetInterval();
        });
    </script>
@endsection