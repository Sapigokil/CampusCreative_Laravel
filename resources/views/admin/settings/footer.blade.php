@extends('layouts.main')

@section('title', 'Pengaturan Footer')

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
    .alert-info { background-color: #e2e3e5; color: #383d41; padding: 10px 14px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 10px; border-left: 4px solid #6c757d; }
    .alert-success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb; max-width: 900px; }
    .form-row { display: flex; gap: 20px; }
    .form-row > .form-group { flex: 1; }
    @media (max-width: 768px) {
        .form-row { flex-direction: column; gap: 0; }
    }
</style>
@endpush

@section('content')
<div style="margin-bottom: 20px;">
    <h2>Pengaturan Footer</h2>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('admin.settings.footer.update') }}" method="POST">
    @csrf
    @method('PUT')

    {{-- BLOK 1: IDENTITAS & DESKRIPSI --}}
    <div class="form-container">
        <div class="section-divider">1. Deskripsi &amp; Identitas Footer</div>

        <div class="form-group">
            <label for="description">Deskripsi Singkat Agensi</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $footer->description) }}</textarea>
            @error('description') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="alert-info">
            Daftar <strong>Layanan Kami</strong> di footer otomatis diambil dari menu <strong>Layanan</strong> yang berstatus aktif, sehingga tidak perlu diisi manual di sini.
        </div>
    </div>

    {{-- BLOK 2: INFORMASI KONTAK --}}
    <div class="form-container">
        <div class="section-divider">2. Informasi Kontak</div>

        <div class="form-group">
            <label for="address">Alamat Lengkap</label>
            <div class="alert-info">Tekan <strong>Enter</strong> untuk memisahkan baris alamat (akan otomatis tampil sebagai baris baru di footer).</div>
            <textarea name="address" id="address" class="form-control" rows="3">{{ old('address', $footer->address) }}</textarea>
            @error('address') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="phone">Nomor WhatsApp / Telepon (Tampilan)</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $footer->phone) }}" placeholder="+62 816 282 136">
                @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $footer->email) }}" placeholder="halo@campus.web.id">
                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- BLOK 3: TAUTAN KONTAK & MEDIA SOSIAL --}}
    <div class="form-container">
        <div class="section-divider">3. Tautan Kontak &amp; Media Sosial</div>

        <div class="form-row">
            <div class="form-group">
                <label for="whatsapp_url">URL WhatsApp</label>
                <input type="url" name="whatsapp_url" id="whatsapp_url" class="form-control" value="{{ old('whatsapp_url', $footer->whatsapp_url) }}" placeholder="https://wa.me/62816282136">
                @error('whatsapp_url') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="instagram_url">URL Instagram (Opsional)</label>
                <input type="url" name="instagram_url" id="instagram_url" class="form-control" value="{{ old('instagram_url', $footer->instagram_url) }}" placeholder="https://instagram.com/...">
                @error('instagram_url') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tiktok_url">URL TikTok (Opsional)</label>
                <input type="url" name="tiktok_url" id="tiktok_url" class="form-control" value="{{ old('tiktok_url', $footer->tiktok_url) }}" placeholder="https://tiktok.com/@...">
                @error('tiktok_url') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="youtube_url">URL YouTube (Opsional)</label>
                <input type="url" name="youtube_url" id="youtube_url" class="form-control" value="{{ old('youtube_url', $footer->youtube_url) }}" placeholder="https://youtube.com/@...">
                @error('youtube_url') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label for="linkedin_url">URL LinkedIn (Opsional)</label>
                <input type="url" name="linkedin_url" id="linkedin_url" class="form-control" value="{{ old('linkedin_url', $footer->linkedin_url) }}" placeholder="https://linkedin.com/...">
                @error('linkedin_url') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- BLOK 4: COPYRIGHT --}}
    <div class="form-container">
        <div class="section-divider">4. Teks Copyright</div>

        <div class="form-group">
            <label for="copyright_text">Teks Hak Cipta (Bagian Bawah Footer)</label>
            <input type="text" name="copyright_text" id="copyright_text" class="form-control" value="{{ old('copyright_text', $footer->copyright_text) }}">
            @error('copyright_text') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div style="margin-top: 25px;">
            <button type="submit" class="btn-primary">Simpan Perubahan Footer</button>
        </div>
    </div>
</form>
@endsection