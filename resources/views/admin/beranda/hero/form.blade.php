@extends('layouts.main')

@section('title', $hero->exists ? 'Edit Hero Image' : 'Tambah Hero Image')

@push('styles')
<style>
    .header-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .header-action h2 {
        margin: 0;
        font-size: 1.4rem;
    }
    .form-container { 
        background: white; 
        padding: 25px; 
        border-radius: 8px; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
        max-width: 820px; 
    }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; font-size: 14px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-control { 
        width: 100%; 
        padding: 10px 12px; 
        border: 1px solid #ccc; 
        border-radius: 6px; 
        box-sizing: border-box; 
        font-family: inherit; 
        font-size: 14px;
    }
    .form-control:focus { outline: none; border-color: #007bff; }
    .btn { 
        display: inline-flex; 
        align-items: center; 
        justify-content: center; 
        padding: 10px 20px; 
        border-radius: 6px; 
        color: white; 
        border: none; 
        cursor: pointer; 
        text-decoration: none; 
        font-size: 14px; 
        font-weight: 600;
        font-family: inherit;
        transition: background-color 0.2s ease;
    }
    .btn-primary { background-color: #007bff; }
    .btn-primary:hover { background-color: #0056b3; }
    .btn-secondary { background-color: #6c757d; }
    .btn-secondary:hover { background-color: #5a6268; }
    .form-actions { display: flex; gap: 10px; margin-top: 30px; flex-wrap: wrap; }
    .text-danger { color: #dc3545; font-size: 12px; margin-top: 5px; display: block; }
    .img-preview { margin-top: 8px; border-radius: 6px; border: 1px solid #ddd; padding: 4px; background: #f9f9f9; max-width: 100%; height: auto; }
    .alert-info { background-color: #f1f5f9; color: #334155; padding: 12px 15px; border-radius: 6px; font-size: 13px; margin-bottom: 12px; border-left: 4px solid #007bff; line-height: 1.5; }

    @media (max-width: 640px) {
        .form-container { padding: 16px; }
        .form-row { grid-template-columns: 1fr; gap: 15px; }
        .form-actions .btn { width: 100%; }
    }
</style>
@endpush

@section('content')
<div class="header-action">
    <h2>{{ $hero->exists ? 'Edit Hero Image (Slider)' : 'Tambah Hero Image (Slider) Baru' }}</h2>
</div>

<div class="form-container">
    <form action="{{ $hero->exists ? route('admin.beranda.hero.update', $hero->id) : route('admin.beranda.hero.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($hero->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="image">File Gambar Slider *</label>
            
            <div class="alert-info">
                <strong>Panduan Resolusi Gambar:</strong><br>
                Gunakan gambar rasio <strong>1:1</strong> atau resolusi minimum <strong>1080px</strong>. Format: PNG tanpa latar belakang (Maks. 2MB).
            </div>

            <input type="file" name="image" id="image" class="form-control" accept="image/*" {{ $hero->exists ? '' : 'required' }}>
            
            @if($hero->exists && $hero->image)
                <div style="margin-top: 10px;">
                    <span style="font-size: 12px; color:#666;">Gambar Saat Ini:</span><br>
                    <img src="{{ asset('storage/' . $hero->image) }}" alt="Preview" width="260" class="img-preview">
                </div>
            @endif
            
            @error('image') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="title">Judul Teks Besar (Opsional)</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $hero->title) }}" placeholder="Contoh: Agensi Industri Kreatif Profesional">
            @error('title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="subtitle">Sub Judul / Deskripsi (Opsional)</label>
            <textarea name="subtitle" id="subtitle" class="form-control" rows="3" placeholder="Contoh: Campus Creative hadir membantu individu, komunitas, dan perusahaan...">{{ old('subtitle', $hero->subtitle) }}</textarea>
            @error('subtitle') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-row">
            <div>
                <label for="button_text">Teks Tombol Utama (Opsional)</label>
                <input type="text" name="button_text" id="button_text" class="form-control" value="{{ old('button_text', $hero->button_text) }}" placeholder="Default: Hubungi Kami">
                @error('button_text') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="button_url">URL / Link Tombol (Opsional)</label>
                <input type="text" name="button_url" id="button_url" class="form-control" value="{{ old('button_url', $hero->button_url) }}" placeholder="Default: https://wa.me/62816282136">
                @error('button_url') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="order_position">Urutan Tampil *</label>
                <input type="number" name="order_position" id="order_position" class="form-control" min="1" value="{{ old('order_position', $hero->order_position ?? 1) }}" required>
                @error('order_position') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="is_active">Status Publikasi *</label>
                <select name="is_active" id="is_active" class="form-control" required>
                    <option value="1" {{ old('is_active', $hero->is_active ?? 1) == 1 ? 'selected' : '' }}>Aktif (Tampilkan)</option>
                    <option value="0" {{ old('is_active', $hero->is_active) === 0 || old('is_active', $hero->is_active) === '0' ? 'selected' : '' }}>Draft (Sembunyikan)</option>
                </select>
                @error('is_active') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $hero->exists ? 'Perbarui Data' : 'Simpan Data' }}</button>
            <a href="{{ route('admin.beranda.hero.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection