@extends('layouts.main')

@section('title', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')

@push('styles')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); max-width: 960px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
    .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: sans-serif; }
    .form-control:focus { outline: none; border-color: #ff6b00; }
    .btn { padding: 10px 20px; border-radius: 4px; color: white; border: none; cursor: pointer; text-decoration: none; display: inline-block; font-weight: bold; }
    .btn-primary { background-color: #000000; }
    .btn-primary:hover { background-color: #333333; }
    .btn-secondary { background-color: #6c757d; }
    .text-danger { color: #dc3545; font-size: 12px; margin-top: 5px; display: block; }
    .img-preview { margin-top: 10px; border-radius: 4px; border: 1px solid #ddd; padding: 5px; background: #f9f9f9; object-fit: cover; }
    .alert-info { background-color: #f8f9fa; color: #383d41; padding: 12px 15px; border-radius: 6px; font-size: 0.9rem; margin-bottom: 12px; border-left: 4px solid #ff6b00; }
    .section-divider { border: 0; border-top: 2px dashed #e2e8f0; margin: 30px 0 25px 0; }
    .section-badge { display: inline-block; background: #ff6b00; color: #fff; font-size: 11px; font-weight: bold; text-transform: uppercase; padding: 4px 10px; border-radius: 4px; margin-bottom: 8px; letter-spacing: 0.5px; }
    .note-editor.note-frame { border-color: #ccc; }
</style>
@endpush

@section('content')
<div style="margin-bottom: 20px;">
    <h2>{{ $service->exists ? 'Edit Layanan Utama' : 'Tambah Layanan Utama Baru' }}</h2>
</div>

<div class="form-container">
    <form action="{{ $service->exists ? route('admin.beranda.services.update', $service->id) : route('admin.beranda.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($service->exists)
            @method('PUT')
        @endif

        <span class="section-badge">Bagian 1 • Tampilan Kartu Beranda</span>

        <div class="form-group">
            <label for="title">Judul / Nama Layanan *</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $service->title) }}" required placeholder="Contoh: Editing Video">
            @error('title') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="thumbnail">Gambar Thumbnail *</label>
            <div class="alert-info">
                <strong>💡 Ketentuan & Resolusi Gambar:</strong><br>
                Format yang didukung: <strong>JPG, JPEG, PNG, atau WEBP</strong> dengan ukuran maksimal <strong>2MB</strong>. Disarankan rasio mendatar (misal 600x400px).
            </div>

            <input type="file" name="thumbnail" id="thumbnail" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp" {{ $service->exists ? '' : 'required' }}>
            <span id="thumbnail-client-error" class="text-danger" style="display: none;"></span>

            @if($service->exists && $service->thumbnail)
                <div style="margin-top: 10px;">
                    <img src="{{ asset('storage/' . $service->thumbnail) }}" alt="Preview" width="200" height="120" class="img-preview">
                </div>
            @endif
            @error('thumbnail') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="features">Daftar Ceklist Layanan (Tampil di Beranda) *</label>
            <div class="alert-info" style="font-size: 13px; padding: 8px 12px;">
                Pisahkan setiap poin ceklist dengan baris baru (<strong>Tekan Enter</strong>). Sistem otomatis akan membuatkan ikon centang (✓) di depannya.
            </div>
            <textarea name="features" id="features" class="form-control" rows="5" required placeholder="Editing Video Pendek (Instagram Reels / TikTok)&#10;Editing Video Panjang (YouTube / Konten Edukasi)&#10;Editing Video Profil Bisnis & Promosi&#10;Color Grading, Transisi & Audio Sync">{{ old('features', $service->features) }}</textarea>
            @error('features') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="form-group" style="display: flex; gap: 20px;">
            <div style="flex: 1;">
                <label for="price">Harga Mulai (Saat Ini) *</label>
                <input type="text" name="price" id="price" class="form-control" value="{{ old('price', $service->price) }}" required placeholder="Contoh: 1.000.000">
                @error('price') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div style="flex: 1;">
                <label for="price_strike">Harga Coret / Sebelum Diskon (Opsional)</label>
                <input type="text" name="price_strike" id="price_strike" class="form-control" value="{{ old('price_strike', $service->price_strike) }}" placeholder="Contoh: Rp 1.500.000">
                @error('price_strike') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <hr class="section-divider">

        <span class="section-badge">Bagian 2 • Halaman Detail Paket</span>

        <div class="form-group">
            <label for="detail_content">Penjelasan Lengkap & Rincian Paket</label>
            <div class="alert-info" style="font-size: 13px;">
                <strong>📝 Panduan Pengisian Detail Paket:</strong><br>
                Gunakan editor di bawah untuk menjabarkan informasi yang tampil saat tombol <em>"Lihat Detail Paket"</em> diklik:<br>
                1. <strong>Gambaran Umum Layanan:</strong> Manfaat utama layanan bagi bisnis klien.<br>
                2. <strong>Rincian Tiap Poin Ceklist:</strong> Spesifikasi detail dari poin-poin di atas (durasi, format file, jumlah revisi, dll).<br>
                3. <strong>FAQ Singkat:</strong> Pertanyaan yang sering diajukan calon klien.
            </div>
            <textarea name="detail_content" id="summernoteDetail">{!! old('detail_content', $service->detail_content) !!}</textarea>
            @error('detail_content') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <hr class="section-divider">

        <!-- <div class="form-group">
            <label for="button_url">Custom URL Tombol (Opsional)</label>
            <input type="text" name="button_url" id="button_url" class="form-control" value="{{ old('button_url', $service->button_url) }}" placeholder="Biarkan kosong agar otomatis membuka halaman Detail Paket">
            <small style="color: #666;">Kosongkan field ini agar tombol <strong>Lihat Detail Paket</strong> otomatis membuka halaman detail layanan ini.</small>
            @error('button_url') <span class="text-danger">{{ $message }}</span> @enderror
        </div> -->

        <div class="form-group" style="display: flex; gap: 20px;">
            <div style="flex: 1;">
                <label for="order_position">Urutan Tampil *</label>
                <input type="number" name="order_position" id="order_position" class="form-control" value="{{ old('order_position', $service->order_position ?? 1) }}" required>
                @error('order_position') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div style="flex: 1;">
                <label for="is_active">Status Publikasi *</label>
                <select name="is_active" id="is_active" class="form-control" required>
                    <option value="1" {{ old('is_active', $service->is_active ?? 1) == '1' ? 'selected' : '' }}>Aktif (Tampilkan)</option>
                    <option value="0" {{ old('is_active', $service->is_active) === 0 ? 'selected' : '' }}>Draft (Sembunyikan)</option>
                </select>
                @error('is_active') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">{{ $service->exists ? 'Perbarui Data' : 'Simpan Data' }}</button>
            <a href="{{ route('admin.beranda.services.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
document.getElementById('thumbnail').addEventListener('change', function() {
    const errorEl = document.getElementById('thumbnail-client-error');
    const file = this.files[0];
    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    const maxSize = 2 * 1024 * 1024; // 2MB

    errorEl.style.display = 'none';
    errorEl.textContent = '';

    if (!file) return;

    if (!allowedTypes.includes(file.type)) {
        errorEl.textContent = 'Format file "' + file.name + '" tidak didukung. Harap pilih JPG, JPEG, PNG, atau WEBP.';
        errorEl.style.display = 'block';
        this.value = '';
        return;
    }

    if (file.size > maxSize) {
        const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
        errorEl.textContent = 'Ukuran gambar (' + sizeMB + ' MB) melebihi batas maksimal 2MB.';
        errorEl.style.display = 'block';
        this.value = '';
    }
});

$(document).ready(function() {
    $('#summernoteDetail').summernote({
        height: 380,
        placeholder: 'Tulis gambaran umum layanan, rincian setiap paket, dan FAQ di sini...',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                let data = new FormData();
                data.append("upload", files[0]);
                data.append("_token", "{{ csrf_token() }}");
                $.ajax({
                    url: '{{ route("admin.posts.upload-image") }}',
                    cache: false, contentType: false, processData: false, data: data, type: "POST",
                    success: function(res) {
                        if (res.url) {
                            $('#summernoteDetail').summernote('insertImage', res.url);
                        }
                    }
                });
            }
        }
    });
});
</script>
@endpush