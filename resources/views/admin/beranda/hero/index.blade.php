@extends('layouts.main')

@section('title', 'Kelola Hero Image')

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
    .img-thumbnail { border-radius: 6px; object-fit: cover; border: 1px solid #eee; display: block; }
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
    <h2>Manajemen Hero Image (Slider)</h2>
    <a href="{{ route('admin.beranda.hero.create') }}" class="btn btn-primary">+ Tambah Hero Baru</a>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th style="width: 70px;">Urutan</th>
                <th style="width: 150px;">Gambar</th>
                <th>Judul &amp; Tombol CTA</th>
                <th style="width: 110px;">Status</th>
                <th style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($heroes as $hero)
            <tr>
                <td><strong>#{{ $hero->order_position }}</strong></td>
                <td>
                    <img src="{{ asset('storage/' . $hero->image) }}" alt="Hero Image" width="120" height="70" class="img-thumbnail">
                </td>
                <td>
                    <strong>{{ $hero->title ?: 'Tidak Ada Judul' }}</strong><br>
                    <small style="color: #666;">
                        Tombol: <strong>{{ $hero->button_text ?: 'Hubungi Kami (Default)' }}</strong>
                        &bull; URL: {{ $hero->button_url ?: 'WhatsApp Default' }}
                    </small>
                </td>
                <td>
                    @if($hero->is_active)
                        <span class="badge-success">Aktif</span>
                    @else
                        <span class="badge-secondary">Draft</span>
                    @endif
                </td>
                <td>
                    <div class="action-group">
                        <a href="{{ route('admin.beranda.hero.edit', $hero->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.beranda.hero.destroy', $hero->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus slide hero ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #888;">Belum ada data hero slider yang ditambahkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection