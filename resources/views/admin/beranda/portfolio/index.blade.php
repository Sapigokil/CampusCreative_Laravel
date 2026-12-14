@extends('layouts.main')

@section('title', 'Kelola Portofolio')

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
    }
    .btn-primary { background-color: #007bff; }
    .btn-primary:hover { background-color: #0056b3; }
    .btn-warning { background-color: #ffc107; color: #111111; }
    .btn-warning:hover { background-color: #e0a800; }
    .btn-danger { background-color: #dc3545; }
    .btn-danger:hover { background-color: #c82333; }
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
        min-width: 720px; 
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

    .badge-success { background-color: #28a745; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; white-space: nowrap; }
    .badge-secondary { background-color: #6c757d; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; white-space: nowrap; }
    .img-thumb { border-radius: 6px; object-fit: cover; display: block; border: 1px solid #eee; }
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
    <h2>Manajemen Portofolio / Karya</h2>
    <a href="{{ route('admin.beranda.portfolios.create') }}" class="btn btn-primary">+ Tambah Portofolio</a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th style="width: 50px;">Urutan</th>
                <th style="width: 150px;">Gambar Layar</th>
                <th>Judul Proyek</th>
                <th>Kategori</th>
                <th>Status</th>
                <th style="width: 130px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($portfolios as $portfolio)
            <tr>
                <td>{{ $portfolio->order_position }}</td>
                <td>
                    @php
                        $isExternalThumb = \Illuminate\Support\Str::startsWith($portfolio->image, ['http://', 'https://']);
                    @endphp
                    <img src="{{ $isExternalThumb ? $portfolio->image : asset('storage/' . $portfolio->image) }}" alt="Preview" width="120" height="70" class="img-thumb">
                </td>
                <td>
                    <strong>{{ $portfolio->title }}</strong>
                </td>
                <td>
                    <span style="color: #007bff; font-weight: bold; font-size: 13px;">{{ $portfolio->category }}</span>
                </td>
                <td>
                    @if($portfolio->is_active)
                        <span class="badge-success">Aktif</span>
                    @else
                        <span class="badge-secondary">Draft</span>
                    @endif
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.beranda.portfolios.edit', $portfolio->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.beranda.portfolios.destroy', $portfolio->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus portofolio ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #888;">Belum ada portofolio yang ditambahkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection