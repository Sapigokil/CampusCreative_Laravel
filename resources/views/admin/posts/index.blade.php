@extends('layouts.main')

@section('title', 'Manajemen Artikel')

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
        line-height: 1.3;
    }
    .btn { 
        display: inline-flex; 
        align-items: center; 
        justify-content: center; 
        padding: 10px 15px; 
        border-radius: 6px; 
        text-decoration: none; 
        color: white; 
        border: none; 
        cursor: pointer; 
        font-size: 14px; 
        font-weight: 600;
        white-space: nowrap; 
        font-family: inherit;
        transition: background-color 0.2s ease;
    }
    .btn-primary { background-color: #007bff; }
    .btn-primary:hover { background-color: #0056b3; }
    .btn-warning { background-color: #ffc107; color: #111111; }
    .btn-warning:hover { background-color: #e0a800; }
    .btn-danger { background-color: #dc3545; }
    .btn-danger:hover { background-color: #c82333; }
    .btn-success { background-color: #28a745; }
    .btn-success:hover { background-color: #218838; }
    .btn-secondary { background-color: #6c757d; }
    .btn-secondary:hover { background-color: #5a6268; }
    .btn-info { background-color: #17a2b8; }
    .btn-info:hover { background-color: #138496; }
    .btn-sm { padding: 6px 12px; font-size: 12px; }

    .table-container { 
        background: white; 
        padding: 20px; 
        border-radius: 8px; 
        box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
        overflow-x: auto; 
        -webkit-overflow-scrolling: touch;
    }
    .table { 
        width: 100%; 
        min-width: 780px; 
        border-collapse: collapse; 
    }
    .table th, .table td { 
        padding: 12px 15px; 
        border-bottom: 1px solid #ddd; 
        text-align: left; 
        vertical-align: middle; 
    }
    .table th { background-color: #f8f9fa; font-weight: bold; color: #333; }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .action-group form {
        margin: 0;
    }

    .badge-success { background-color: #28a745; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; white-space: nowrap; text-transform: capitalize; }
    .badge-warning { background-color: #ffc107; color: #111111; padding: 4px 10px; border-radius: 12px; font-size: 12px; white-space: nowrap; text-transform: capitalize; }
    .badge-secondary { background-color: #6c757d; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; white-space: nowrap; text-transform: capitalize; }
    .alert-success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #c3e6cb; }

    @media (max-width: 640px) {
        .header-action {
            flex-direction: column;
            align-items: flex-start;
        }
        .header-action h2 {
            font-size: 1.2rem;
        }
        .header-action .btn-primary {
            width: 100%;
        }
        .table-container {
            padding: 12px;
        }
    }
</style>
@endpush

@section('content')
<div class="header-action">
    <h2>Manajemen Artikel / Blog</h2>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Judul Artikel</th>
                <th style="width: 150px;">Contributor</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 150px;">Tanggal</th>
                <th style="width: 240px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $index => $post)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $post->title }}</strong>
                </td>
                <td>{{ $post->author->name ?? 'Anonim' }}</td>
                <td>
                    @if($post->status == 'published')
                        <span class="badge-success">Published</span>
                    @elseif($post->status == 'draft')
                        <span class="badge-warning">Draft</span>
                    @else
                        <span class="badge-secondary">Archived</span>
                    @endif
                </td>
                <td>
                    {{ $post->created_at->format('d/m/Y') }}<br>
                    <small style="color: #666;">{{ $post->created_at->diffForHumans() }}</small>
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <button type="button" onclick="copyUrl('{{ url('/artikel/'.$post->slug) }}')" class="btn btn-info btn-sm">Copy URL</button>

                        @if($post->status != 'archived')
                            <form action="{{ route('admin.posts.archive', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm">Arsip</button>
                            </form>
                        @else
                            <form action="{{ route('admin.posts.publish', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">Publish</button>
                            </form>
                        @endif

                        <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini selamanya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #888;">Belum ada artikel yang ditambahkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    function copyUrl(url) {
        navigator.clipboard.writeText(url).then(function() {
            alert('URL berhasil disalin ke clipboard!');
        }, function(err) {
            console.error('Gagal menyalin URL: ', err);
        });
    }
</script>
@endpush