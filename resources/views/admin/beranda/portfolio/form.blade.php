@extends('layouts.main')

@section('title', $portfolio->exists ? 'Edit Portofolio' : 'Tambah Portofolio')

@push('styles')
<style>
    .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-width: 800px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
    .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: sans-serif; }
    .form-control:focus { outline: none; border-color: #007bff; }
    .btn { padding: 10px 20px; border-radius: 4px; color: white; border: none; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-primary { background-color: #007bff; }
    .btn-secondary { background-color: #6c757d; }
    .text-danger { color: #dc3545; font-size: 12px; margin-top: 5px; display: block; }
    .img-preview { margin-top: 10px; border-radius: 4px; border: 1px solid #ddd; padding: 5px; background: #f9f9f9; object-fit: cover; }
    .alert-info { background-color: #e2e3e5; color: #383d41; padding: 12px 15px; border-radius: 6px; font-size: 0.9rem; margin-bottom: 15px; border-left: 4px solid #6c757d; }
</style>
@endpush

@section('content')
<div style="margin-bottom: 20px;">
    <h2>{{ $portfolio->exists ? 'Edit Portofolio / Karya' : 'Tambah Portofolio / Karya Baru' }}</h2>
</div>

<div class="form-container">
    <form action="{{ $portfolio->exists ? route('admin.beranda.portfolios.update', $portfolio->id) : route('admin.beranda.portfolios.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($portfolio->exists)
            @method('PUT')
        @endif

        <div class="form-group" style="display: flex; gap: 20px;">
            <div style="flex: 2;">
                <label for="title">Judul Proyek *</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $portfolio->title) }}" required placeholder="Contoh: Aplikasi E-Rapor Sekolah">
                @error('title') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div style="flex: 1;">
                <label for="category">Kategori / Layanan *</label>
                <select name="category" id="category" class="form-control" required>
                    <option value="" disabled {{ old('category', $portfolio->category) ? '' : 'selected' }}>-- Pilih Layanan --</option>
                    
                    @foreach($services as $service)
                        <option value="{{ $service->title }}" {{ old('category', $portfolio->category) == $service->title ? 'selected' : '' }}>
                            {{ $service->title }}
                        </option>
                    @endforeach

                    {{-- Menjaga kompatibilitas jika data lama memiliki kategori di luar daftar aktif --}}
                    @if($portfolio->exists && $portfolio->category && $portfolio->category !== 'Lainnya' && !$services->contains('title', $portfolio->category))
                        <option value="{{ $portfolio->category }}" selected>{{ $portfolio->category }}</option>
                    @endif

                    <option value="Lainnya" {{ old('category', $portfolio->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('category') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        @php
            $isVideoDefault = old('media_type')
                ? old('media_type') === 'video'
                : ($portfolio->exists && \Illuminate\Support\Str::startsWith($portfolio->image, ['http://', 'https://']));
        @endphp

        <div class="form-group">
            <label>Tipe Media Portofolio *</label>
            <div style="display: flex; gap: 20px; margin-top: 8px;">
                <label style="font-weight: normal; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                    <input type="radio" name="media_type" value="image" {{ !$isVideoDefault ? 'checked' : '' }} onchange="toggleMediaFields()">
                    Upload Gambar (Mockup / Desain)
                </label>
                <label style="font-weight: normal; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                    <input type="radio" name="media_type" value="video" {{ $isVideoDefault ? 'checked' : '' }} onchange="toggleMediaFields()">
                    Link Video (Google Drive / YouTube — Thumbnail Otomatis)
                </label>
            </div>
        </div>

        {{-- OPSI 1: UPLOAD GAMBAR --}}
        <div id="section-media-image" style="{{ $isVideoDefault ? 'display:none;' : '' }}">
            <div class="form-group">
                <label for="image">Gambar Mockup / Screenshot *</label>
                <div class="alert-info">
                    <strong>💡 Resolusi yang disarankan:</strong> Format mendatar/landscape (misal: 800x600px), maksimal 2MB.
                </div>
                <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">

                @if($portfolio->exists && $portfolio->image && !$isVideoDefault)
                    <div style="margin-top: 10px;">
                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="Preview" width="250" height="150" class="img-preview">
                    </div>
                @endif
                @error('image') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="link">URL / Link Proyek (Opsional)</label>
                <input type="url" name="link" id="link" class="form-control" value="{{ old('link', !$isVideoDefault ? $portfolio->link : '') }}" placeholder="Contoh: https://klien-website.com">
                <small style="color: #666; font-size:12px;">Biarkan kosong jika proyek bersifat rahasia/internal.</small>
                @error('link') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- OPSI 2: LINK VIDEO & THUMBNAIL OTOMATIS --}}
        <div id="section-media-video" style="{{ !$isVideoDefault ? 'display:none;' : '' }}">
            <div class="form-group">
                <label for="video_link">Link Video (Google Drive / YouTube) *</label>
                <div class="alert-info">
                    <strong>💡 Ketentuan Link Video:</strong> Masukkan link berbagi <strong>Google Drive</strong> (pastikan akses diset ke <em>"Siapa saja yang memiliki link"</em>) atau link <strong>YouTube</strong>. Thumbnail akan dibuat otomatis.
                </div>
                <input type="url" name="video_link" id="video_link" class="form-control"
                    value="{{ old('video_link', $isVideoDefault ? $portfolio->link : '') }}"
                    placeholder="Contoh: https://drive.google.com/file/d/14ubtzVhmMzDeJzszijdGMeFbbiD7Ec5q/view"
                    oninput="previewVideoThumbnail(this.value)">
                @error('video_link') <span class="text-danger">{{ $message }}</span> @enderror

                <div id="video-thumb-preview-box" style="margin-top: 12px; {{ ($isVideoDefault && $portfolio->image) ? '' : 'display:none;' }}">
                    <span style="font-size: 12px; color: #666; display: block; margin-bottom: 5px;">Preview Thumbnail Otomatis:</span>
                    <img id="video-thumb-preview-img"
                        src="{{ ($isVideoDefault && $portfolio->image) ? $portfolio->image : '' }}"
                        alt="Preview Thumbnail Video" width="250" height="150" class="img-preview">
                </div>
            </div>
        </div>

        <div class="form-group" style="display: flex; gap: 20px;">
            <div style="flex: 1;">
                <label for="order_position">Urutan Tampil *</label>
                <input type="number" name="order_position" id="order_position" class="form-control" value="{{ old('order_position', $portfolio->order_position ?? 1) }}" required>
                @error('order_position') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div style="flex: 1;">
                <label for="is_active">Status Publikasi *</label>
                <select name="is_active" id="is_active" class="form-control" required>
                    <option value="1" {{ old('is_active', $portfolio->is_active ?? 1) == '1' ? 'selected' : '' }}>Aktif (Tampilkan)</option>
                    <option value="0" {{ old('is_active', $portfolio->is_active) === 0 ? 'selected' : '' }}>Draft (Sembunyikan)</option>
                </select>
                @error('is_active') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">{{ $portfolio->exists ? 'Perbarui Data' : 'Simpan Data' }}</button>
            <a href="{{ route('admin.beranda.portfolios.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
<script>
function toggleMediaFields() {
    const selected = document.querySelector('input[name="media_type"]:checked').value;
    document.getElementById('section-media-image').style.display = (selected === 'image') ? 'block' : 'none';
    document.getElementById('section-media-video').style.display = (selected === 'video') ? 'block' : 'none';
}

function previewVideoThumbnail(url) {
    const box = document.getElementById('video-thumb-preview-box');
    const img = document.getElementById('video-thumb-preview-img');
    let thumbUrl = '';

    // Google Drive
    const driveMatch = url.match(/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/);
    if (driveMatch) {
        thumbUrl = `https://drive.google.com/thumbnail?id=${driveMatch[1]}&sz=w1000`;
    }

    // YouTube
    const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
    if (ytMatch) {
        thumbUrl = `https://img.youtube.com/vi/${ytMatch[1]}/hqdefault.jpg`;
    }

    if (thumbUrl) {
        img.src = thumbUrl;
        box.style.display = 'block';
    } else {
        box.style.display = 'none';
    }
}
</script>
@endsection