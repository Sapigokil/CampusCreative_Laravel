@extends('layouts.main')

@section('title', 'Kelola Tentang Kami (About Us)')

@push('styles')
<style>
    .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-width: 900px; margin-bottom: 25px; }
    .section-divider { border-bottom: 2px solid #f1f3f5; padding-bottom: 10px; margin-bottom: 20px; color: #333; font-size: 1.15rem; font-weight: bold; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
    .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: sans-serif; line-height: 1.5; }
    .form-control:focus { outline: none; border-color: #007bff; }
    .btn-primary { padding: 12px 24px; border-radius: 4px; color: white; background-color: #007bff; border: none; cursor: pointer; font-weight: bold; }
    .btn-primary:hover { background-color: #0056b3; }
    .text-danger { color: #dc3545; font-size: 12px; margin-top: 5px; display: block; }
    .img-preview { margin-top: 10px; border-radius: 4px; border: 1px solid #ddd; padding: 5px; background: #f9f9f9; object-fit: cover; }
    .alert-info { background-color: #e2e3e5; color: #383d41; padding: 10px 14px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 10px; border-left: 4px solid #6c757d; }
    .alert-success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb; max-width: 900px; }
</style>
@endpush

@section('content')
<div style="margin-bottom: 20px;">
    <h2>Manajemen Halaman Tentang Kami (About Us)</h2>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- BLOK 1: HERO SECTION --}}
    <div class="form-container">
        <div class="section-divider">1. Bagian Header / Hero</div>

        <div class="form-group">
            <label for="hero_title">Judul Utama Hero *</label>
            <input type="text" name="hero_title" id="hero_title" class="form-control" value="{{ old('hero_title', $about->hero_title) }}" required>
            @error('hero_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="hero_subtitle">Subjudul / Deskripsi Singkat Hero *</label>
            <textarea name="hero_subtitle" id="hero_subtitle" class="form-control" rows="2" required>{{ old('hero_subtitle', $about->hero_subtitle) }}</textarea>
            @error('hero_subtitle') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="hero_image">Gambar Background Hero (Opsional)</label>
            <div class="alert-info">Kosongkan jika tetap ingin menggunakan gambar latar bawaan (rasio mendatar, maks 2MB, JPG/PNG/WEBP).</div>
            <input type="file" name="hero_image" id="hero_image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
            <div style="margin-top: 10px;">
                <img src="{{ $about->hero_image ? asset('storage/' . $about->hero_image) : asset('assets/img/hero-bg.jpeg') }}" alt="Hero Preview" width="240" height="120" class="img-preview">
            </div>
            @error('hero_image') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- BLOK 2: SEJARAH SINGKAT --}}
    <div class="form-container">
        <div class="section-divider">2. Bagian Sejarah & Perjalanan Kami</div>

        <div class="form-group">
            <label for="story_title">Judul Section *</label>
            <input type="text" name="story_title" id="story_title" class="form-control" value="{{ old('story_title', $about->story_title) }}" required>
            @error('story_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="story_content">Isi Cerita / Sejarah Perusahaan *</label>
            <div class="alert-info">Pisahkan antar paragraf dengan menekan <strong>Enter</strong> (baris baru). Setiap paragraf otomatis ditampilkan rata kiri-kanan (<em>justify</em>).</div>
            <textarea name="story_content" id="story_content" class="form-control" rows="9" required>{{ old('story_content', $about->story_content) }}</textarea>
            @error('story_content') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="story_image">Foto Tim / Kantor (Opsional)</label>
            <div class="alert-info">Format JPG/PNG/WEBP maksimal 2MB. Kosongkan jika tetap menggunakan foto bawaan.</div>
            <input type="file" name="story_image" id="story_image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
            <div style="margin-top: 10px;">
                <img src="{{ $about->story_image ? asset('storage/' . $about->story_image) : asset('assets/img/foto-tim.png') }}" alt="Foto Tim" width="200" height="200" class="img-preview">
            </div>
            @error('story_image') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- BLOK 3: MENGAPA MEMILIH KAMI --}}
    <div class="form-container">
        <div class="section-divider">3. Highlight "Mengapa Memilih Kami"</div>

        <div class="form-group">
            <label for="why_title">Judul Box *</label>
            <input type="text" name="why_title" id="why_title" class="form-control" value="{{ old('why_title', $about->why_title) }}" required>
            @error('why_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="why_content">Penjelasan Keunggulan *</label>
            <textarea name="why_content" id="why_content" class="form-control" rows="4" required>{{ old('why_content', $about->why_content) }}</textarea>
            @error('why_content') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- BLOK 4: VISI & MISI --}}
    <div class="form-container">
        <div class="section-divider">4. Visi & Misi Perusahaan</div>

        <div class="form-group">
            <label for="vision_text">Pernyataan Visi *</label>
            <textarea name="vision_text" id="vision_text" class="form-control" rows="3" required>{{ old('vision_text', $about->vision_text) }}</textarea>
            @error('vision_text') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="mission_items">Daftar Poin Misi *</label>
            <div class="alert-info">Pisahkan setiap poin misi dengan baris baru (<strong>Tekan Enter</strong>). Sistem otomatis menambahkan tanda panah (→) di depan setiap poin.</div>
            <textarea name="mission_items" id="mission_items" class="form-control" rows="6" required>{{ old('mission_items', $about->mission_items) }}</textarea>
            @error('mission_items') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- BLOK 5: CTA SECTION --}}
    <div class="form-container">
        <div class="section-divider">5. Ajakan Konsultasi (CTA Bawah)</div>

        <div class="form-group">
            <label for="cta_title">Judul Ajakan (CTA) *</label>
            <input type="text" name="cta_title" id="cta_title" class="form-control" value="{{ old('cta_title', $about->cta_title) }}" required>
            @error('cta_title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="cta_subtitle">Deskripsi Ajakan *</label>
            <textarea name="cta_subtitle" id="cta_subtitle" class="form-control" rows="3" required>{{ old('cta_subtitle', $about->cta_subtitle) }}</textarea>
            @error('cta_subtitle') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group" style="display: flex; gap: 20px;">
            <div style="flex: 1;">
                <label for="cta_button_text">Teks Tombol *</label>
                <input type="text" name="cta_button_text" id="cta_button_text" class="form-control" value="{{ old('cta_button_text', $about->cta_button_text) }}" required>
                @error('cta_button_text') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div style="flex: 2;">
                <label for="cta_button_url">Link Tujuan Tombol (WhatsApp / Halaman Kontak) *</label>
                <input type="text" name="cta_button_url" id="cta_button_url" class="form-control" value="{{ old('cta_button_url', $about->cta_button_url) }}" required>
                @error('cta_button_url') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="margin-top: 25px;">
            <button type="submit" class="btn-primary">Simpan Perubahan Halaman Tentang Kami</button>
        </div>
    </div>
</form>
@endsection