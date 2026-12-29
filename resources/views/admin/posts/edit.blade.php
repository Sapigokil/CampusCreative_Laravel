@extends('layouts.main')

@section('title', 'Edit Artikel')

@push('styles')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .admin-grid { display: grid; grid-template-columns: 1fr 350px; gap: 25px; align-items: start; }
    .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; color: #333; }
    .form-group { margin-bottom: 20px; }
    label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 14px; color: #333; }
    input[type="text"], input[type="url"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; color: #333; }

    .form-sidebar-card { padding: 20px; }
    .form-sidebar-card h3 { margin-top: 0; font-size: 16px; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; color: #000; }

    .img-preview { width: 100%; aspect-ratio: 16/9; background: #f0f0f0; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; overflow: hidden; cursor: pointer; color: #666; }
    .img-preview img { width: 100%; height: 100%; object-fit: cover; }

    .btn-block { width: 100%; margin-bottom: 10px; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
    .btn-publish { background: #000; color: white; }
    .btn-publish:hover { background: #333; }
    .btn-draft { background: #eee; color: #333; border: 1px solid #ddd; }
    .btn-draft:hover { background: #e2e2e2; }

    .note-editor.note-frame { border-color: #ccc; }
    .note-editor .note-editing-area img.note-float-center {
        display: block !important;
        margin-left: auto !important;
        margin-right: auto !important;
        float: none !important;
    }
    .note-editor .note-editing-area img {
        -webkit-user-drag: none;
        user-drag: none;
    }

    .media-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 5px; max-height: 150px; overflow-y: auto; background: #f9f9f9; border: 1px solid #ddd; padding: 5px; }
    .media-item { cursor: pointer; aspect-ratio: 1/1; overflow: hidden; background: #eee; }
    .media-item img { width: 100%; height: 100%; object-fit: cover; }

    .alert { padding: 15px; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; }
    .alert-danger { padding: 15px; background: #f8d7da; color: #721c24; border-radius: 4px; margin-bottom: 20px; }
    .share-link-box { display: flex; margin-top: 15px; gap: 5px; background: #fff; padding: 10px; border-radius: 4px; border: 1px solid #c3e6cb; }
    .share-link-box input { flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px; background: #f9f9f9; color: #333; outline: none; }
    .share-link-box button { padding: 8px 15px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
    .share-link-box button:hover { background: #218838; }

    .editor-tips { font-size: 12px; color: #666; margin-top: 8px; padding: 8px 12px; background: #f8f9fa; border-left: 3px solid #ff6b00; display: inline-block; }
    .checkbox-label { display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; margin-bottom: 0; }
    .checkbox-label input[type="checkbox"] { width: auto; cursor: pointer; }
</style>
@endpush

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0;">Edit Artikel</h2>
    <a href="{{ route('admin.posts.index') }}" style="color: #333; text-decoration: none; font-weight: bold;">&larr; Kembali ke Daftar Artikel</a>
</div>

@if($errors->any())
    <div class="alert-danger">
        <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert">
        <strong>{{ session('success') }}</strong>
        @if(session('post_status') == 'published' && session('post_url'))
            <div class="share-link-box">
                <input type="text" id="postLink" value="{{ session('post_url') }}" readonly>
                <button type="button" onclick="copyPostLink()">Copy URL</button>
            </div>
        @endif
    </div>
@endif

<form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="admin-grid">
        <div class="main-content">
            <div class="card">
                <div class="form-group">
                    <label>Judul Artikel</label>
                    <input type="text" name="title" id="titleInput" value="{{ old('title', $post->title) }}" placeholder="Masukkan judul..." required>
                </div>

                <div class="form-group">
                    <label>Permalink / Slug</label>
                    <input type="text" name="slug" id="slugInput" value="{{ old('slug', $post->slug) }}" placeholder="url-artikel-anda">
                    <small style="color: #666;">Biarkan kosong untuk generate otomatis dari judul.</small>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label>Isi Konten</label>
                    <textarea name="content" id="summernote">{!! old('content', $post->content) !!}</textarea>
                    <div class="editor-tips">
                        <strong>💡 Tips:</strong> Untuk memindah posisi gambar, jangan di-drag. Klik gambar, tekan <code>Ctrl + X</code> (Cut), lalu klik di posisi baru dan tekan <code>Ctrl + V</code> (Paste).
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>SEO & Ringkasan</h3>
                <div class="form-group">
                    <label>Meta Title (Opsional)</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" maxlength="255" placeholder="Judul khusus untuk Google (kosongkan jika sama dengan Judul Artikel)...">
                </div>
                <div class="form-group">
                    <label>Ringkasan (Excerpt)</label>
                    <textarea name="excerpt" rows="3" placeholder="Tulis ringkasan pendek untuk halaman depan...">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Meta Description (SEO Google)</label>
                    <textarea name="meta_description" rows="2" maxlength="160" placeholder="Deskripsi yang muncul di hasil pencarian Google (maks. 160 karakter)...">{{ old('meta_description', $post->meta_description) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Canonical URL (Opsional)</label>
                    <input type="url" name="canonical_url" value="{{ old('canonical_url', $post->canonical_url) }}" placeholder="https://contoh.com/artikel/judul-asli">
                    <small style="color: #666;">Biarkan kosong untuk otomatis menggunakan URL artikel ini.</small>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="checkbox-label">
                        <input type="checkbox" name="no_index" value="1" {{ old('no_index', $post->no_index) ? 'checked' : '' }}>
                        <span><strong>No-Index (noindex, nofollow)</strong> — Cegah artikel ini muncul di hasil pencarian Google.</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-sidebar">
            <div class="card form-sidebar-card">
                <h3>Publish</h3>
                <p style="font-size: 13px; color: #666; margin-top: 0;">
                    Status saat ini: <strong style="text-transform: uppercase;">{{ $post->status }}</strong>
                </p>
                <button type="submit" name="action" value="draft" class="btn-block btn-draft">Simpan sebagai Draft</button>
                <button type="submit" name="action" value="publish" class="btn-block btn-publish">Update & Terbitkan</button>
            </div>

            <div class="card form-sidebar-card">
                <h3>Kategori</h3>
                <select name="category_id">
                    <option value="">Tanpa Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="card form-sidebar-card">
                <h3>Tags</h3>
                <input type="text" name="tags" value="{{ old('tags', $post->tags) }}" placeholder="tag1, tag2, tag3...">
                <small style="color: #666;">Pisahkan dengan koma.</small>
            </div>

            <div class="card form-sidebar-card">
                <h3>Featured Image</h3>
                <label for="feat_img" class="img-preview" id="previewContainer">
                    @if($post->featured_image)
                        <span id="previewPlaceholder" style="display:none;">Klik untuk upload</span>
                        <img id="imagePreview" src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
                    @else
                        <span id="previewPlaceholder">Klik untuk upload</span>
                        <img id="imagePreview" style="display:none;">
                    @endif
                </label>
                <input type="file" name="featured_image" id="feat_img" style="display:none;" accept="image/*" onchange="previewImage(this)">
                <small style="color: #666;">Klik gambar di atas untuk mengganti thumbnail (1200x675px).</small>
            </div>

            <div class="card form-sidebar-card">
                <h3>OG Image (Opsional)</h3>
                <label for="og_img" class="img-preview" id="ogPreviewContainer">
                    @if($post->og_image)
                        <span id="ogPreviewPlaceholder" style="display:none;">Klik untuk upload</span>
                        <img id="ogImagePreview" src="{{ asset('storage/' . $post->og_image) }}" alt="{{ $post->title }}">
                    @else
                        <span id="ogPreviewPlaceholder">Klik untuk upload</span>
                        <img id="ogImagePreview" style="display:none;">
                    @endif
                </label>
                <input type="file" name="og_image" id="og_img" style="display:none;" accept="image/*" onchange="previewOgImage(this)">
                <small style="color: #666;">Gambar khusus share WhatsApp/Medsos (1200x630px). Jika kosong, otomatis memakai Featured Image.</small>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    function copyPostLink() {
        var copyText = document.getElementById("postLink");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value).then(function() {
            alert('URL Artikel berhasil disalin: ' + copyText.value);
        });
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).show();
                $('#previewPlaceholder').hide();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewOgImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#ogImagePreview').attr('src', e.target.result).show();
                $('#ogPreviewPlaceholder').hide();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    $(document).ready(function() {
        var imageCenterButton = function (context) {
            var ui = $.summernote.ui;
            var button = ui.button({
                contents: '<i class="note-icon-align-center"></i>',
                tooltip: 'Rata Tengah',
                click: function () {
                    var $img = $(context.invoke('restoreTarget'));
                    if ($img.length) {
                        $img.removeClass('note-float-left note-float-right');
                        $img.addClass('note-float-center');
                        $img.css({ 'display': 'block', 'margin-left': 'auto', 'margin-right': 'auto', 'float': 'none' });
                        context.invoke('editor.afterCommand');
                    }
                }
            });
            return button.render();
        }

        $('#summernote').summernote({
            height: 500,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            buttons: {
                imageCenter: imageCenterButton
            },
            popover: {
                image: [
                    ['image', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
                    ['float', ['floatLeft', 'imageCenter', 'floatRight', 'floatNone']],
                    ['remove', ['removeMedia']]
                ]
            },
            callbacks: {
                onInit: function() {
                    $('.note-editable').on('dragstart', 'img', function(e) {
                        e.preventDefault();
                    });
                },
                onImageUpload: function(files) {
                    $('#summernote').summernote('editor.saveRange');
                    uploadImage(files[0]);
                },
                onDialogShown: function() {
                    $('#summernote').summernote('editor.saveRange');
                    injectMediaLibrary();
                }
            }
        });

        function injectMediaLibrary() {
            let $urlInput = $('.note-group-image-url');
            if ($urlInput.length && !$('.media-library-container').length) {
                $urlInput.after('<div class="media-library-container"><span class="media-library-title" style="color:#333;">Pilih dari galeri:</span><div class="media-grid" id="mediaLibraryGrid" style="color:#333;">Memuat...</div></div>');
                $.getJSON('{{ route("admin.posts.media-library") }}', function(data) {
                    let grid = $('#mediaLibraryGrid').empty();
                    data.forEach(function(img) {
                        let item = $('<div class="media-item"><img src="'+img.url+'"></div>').click(function() {
                            $('#summernote').summernote('editor.restoreRange');
                            $('#summernote').summernote('editor.focus');

                            var imgNode = $('<img>').attr('src', img.url).attr('draggable', 'false')[0];
                            $('#summernote').summernote('insertNode', imgNode);

                            $('.note-modal').hide();
                            $('.note-modal-backdrop').remove();
                        });
                        grid.append(item);
                    });
                });
            }
        }

        function uploadImage(file) {
            let data = new FormData();
            data.append("upload", file);
            data.append("_token", "{{ csrf_token() }}");
            $.ajax({
                url: '{{ route("admin.posts.upload-image") }}',
                cache: false, contentType: false, processData: false, data: data, type: "POST",
                success: function(res) {
                    if(res.url) {
                        $('#summernote').summernote('editor.restoreRange');
                        $('#summernote').summernote('editor.focus');

                        var imgNode = $('<img>').attr('src', res.url).attr('draggable', 'false')[0];
                        $('#summernote').summernote("insertNode", imgNode);
                    }
                }
            });
        }
    });
</script>
@endpush