@extends('layouts.main')

@section('content')
<style>
    .pkg-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        border-radius: 6px;
        border: 1px solid transparent;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: inherit;
    }

    /* Tombol Tambah (Oranye Utama) */
    .pkg-btn-primary {
        background-color: #007bff;
        color: #ffffff;
        padding: 10px 18px;
        font-size: 14px;
    }
    .pkg-btn-primary:hover {
        background-color: #0056b3;
        color: #ffffff;
    }

    /* Tombol Reset Filter */
    .pkg-btn-reset {
        background-color: #fff5ed;
        color: #ff6b00;
        border-color: #ffd3b3;
        padding: 8px 14px;
    }
    .pkg-btn-reset:hover {
        background-color: #ff6b00;
        color: #ffffff;
        border-color: #ff6b00;
    }

    /* Tombol Edit */
    .pkg-btn-edit {
        background-color: #ffc107;
        color: #111111;
    }
    .pkg-btn-edit:hover {
        background-color: #e0a800;
        color: #111111;
    }

    /* Tombol Hapus */
    .pkg-btn-delete {
        background-color: #dc3545;
        color: #ffffff;
    }
    .pkg-btn-delete:hover {
        background-color: #c82333;
        color: #ffffff;
    }
</style>

<div class="container-fluid" style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <div>
            <h2 style="margin: 0; font-weight: 700; color: #000;">Manajemen Paket Layanan</h2>
            <p style="margin: 4px 0 0; color: #666; font-size: 14px;">Kelola opsi paket harga dan rincian fitur untuk masing-masing layanan utama.</p>
        </div>
        <a href="{{ route('admin.beranda.service-packages.create', ['service_id' => request('service_id')]) }}"
           class="pkg-btn pkg-btn-primary">
            + Tambah Paket Layanan
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter berdasarkan Layanan Utama --}}
    <div style="background: #fff; padding: 16px; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 20px;">
        <form action="{{ route('admin.beranda.service-packages.index') }}" method="GET" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <label for="service_id" style="font-weight: 600; color: #000; margin: 0;">Filter Layanan Utama:</label>
            <select name="service_id" id="service_id" onchange="this.form.submit()" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc; min-width: 260px;">
                <option value="">-- Tampilkan Semua Layanan --</option>
                @foreach($services as $srv)
                    <option value="{{ $srv->id }}" {{ request('service_id') == $srv->id ? 'selected' : '' }}>
                        {{ $srv->title }}
                    </option>
                @endforeach
            </select>
            @if(request('service_id'))
                <a href="{{ route('admin.beranda.service-packages.index') }}" class="pkg-btn pkg-btn-reset">
                    &#8634; Reset Filter
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Daftar Paket --}}
    <div style="background: #fff; border-radius: 8px; border: 1px solid #e0e0e0; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; color: #000;">
                    <th style="padding: 12px 15px; width: 60px;">Urutan</th>
                    <th style="padding: 12px 15px;">Layanan Utama</th>
                    <th style="padding: 12px 15px;">Nama Paket & Fitur</th>
                    <th style="padding: 12px 15px;">Harga</th>
                    <th style="padding: 12px 15px; width: 100px;">Status</th>
                    <th style="padding: 12px 15px; width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($packages as $pkg)
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px 15px; font-weight: 600;">{{ $pkg->order_position }}</td>
                        <td style="padding: 12px 15px;">
                            <span style="background: #f1f1f1; color: #000; padding: 4px 10px; border-radius: 4px; font-size: 13px; font-weight: 600;">
                                {{ $pkg->service->title ?? '-' }}
                            </span>
                        </td>
                        <td style="padding: 12px 15px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <strong style="font-size: 15px; color: #000;">{{ $pkg->name }}</strong>
                                @if($pkg->is_popular)
                                    <span style="background: #ff6b00; color: #fff; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 12px;">
                                        POPULER
                                    </span>
                                @endif
                            </div>
                            @if($pkg->subtitle)
                                <div style="font-size: 12px; color: #666; margin-top: 2px;">{{ $pkg->subtitle }}</div>
                            @endif
                            <small style="color: #28a745; display: block; margin-top: 4px;">
                                ✓ {{ count(array_filter(explode("\n", str_replace("\r", "", $pkg->features)))) }} Poin Fitur
                            </small>
                        </td>
                        <td style="padding: 12px 15px;">
                            @if($pkg->price_prefix)
                                <small style="display: block; color: #666; font-size: 11px;">{{ $pkg->price_prefix }}</small>
                            @endif
                            <strong style="color: #28a745; font-size: 14px;">Rp {{ $pkg->formatted_price }}</strong>
                            @if($pkg->note)
                                <small style="display: block; color: #888; font-size: 11px; margin-top: 2px;">{{ $pkg->note }}</small>
                            @endif
                        </td>
                        <td style="padding: 12px 15px;">
                            @if($pkg->is_active)
                                <span style="background: #28a745; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">Aktif</span>
                            @else
                                <span style="background: #6c757d; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">Draft</span>
                            @endif
                        </td>
                        <td style="padding: 12px 15px;">
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <a href="{{ route('admin.beranda.service-packages.edit', $pkg->id) }}"
                                   class="pkg-btn pkg-btn-edit">
                                   Edit
                                </a>
                                <form action="{{ route('admin.beranda.service-packages.destroy', $pkg->id) }}"
                                      method="POST"
                                      style="margin: 0;"
                                      onsubmit="return confirm('Hapus opsi paket {{ $pkg->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="pkg-btn pkg-btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 30px; text-align: center; color: #777;">
                            Belum ada data opsi paket layanan. Klik <strong>+ Tambah Paket Layanan</strong> untuk mulai menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection