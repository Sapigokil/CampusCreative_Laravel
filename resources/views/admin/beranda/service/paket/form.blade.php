@extends('layouts.main')

@section('content')
<style>
    .pkg-form-wrapper {
        padding: 20px;
        max-width: 900px;
        box-sizing: border-box;
    }
    .pkg-form-wrapper *,
    .pkg-form-wrapper *::before,
    .pkg-form-wrapper *::after {
        box-sizing: border-box;
    }
    .pkg-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .pkg-card {
        background: #fff;
        padding: 24px;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
    }
    .pkg-group {
        margin-bottom: 18px;
        min-width: 0;
    }
    .pkg-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 18px;
    }
    .pkg-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
        align-items: end;
    }
    .pkg-label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #000;
        font-size: 14px;
    }
    .pkg-control {
        width: 100%;
        max-width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        background-color: #fff;
    }
    .pkg-control:focus {
        outline: none;
        border-color: #ff6b00;
    }
    .pkg-checkbox-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-weight: 600;
        color: #000;
        min-height: 42px;
    }
    .pkg-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    @media (max-width: 768px) {
        .pkg-form-wrapper {
            padding: 14px;
        }
        .pkg-card {
            padding: 16px;
        }
        .pkg-grid-2,
        .pkg-grid-3 {
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .pkg-checkbox-wrap {
            min-height: auto;
            padding-top: 4px;
        }
        .pkg-actions button,
        .pkg-actions a {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="container-fluid pkg-form-wrapper">
    <div class="pkg-header">
        <h2 style="margin: 0; font-weight: 700; color: #000; font-size: 22px;">
            {{ $package->exists ? 'Edit Paket Layanan' : 'Tambah Paket Layanan Baru' }}
        </h2>
        <a href="{{ route('admin.beranda.service-packages.index', ['service_id' => $package->service_id]) }}"
           style="color: #555; text-decoration: none; font-weight: 600; font-size: 14px;">
            &larr; Kembali ke Daftar Paket
        </a>
    </div>

    @if($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #f5c6cb;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pkg-card">
        <form action="{{ $package->exists ? route('admin.beranda.service-packages.update', $package->id) : route('admin.beranda.service-packages.store') }}" method="POST">
            @csrf
            @if($package->exists)
                @method('PUT')
            @endif

            {{-- Pilih Layanan Utama --}}
            <div class="pkg-group">
                <label class="pkg-label">Layanan Utama <span style="color: red;">*</span></label>
                <select name="service_id" required class="pkg-control">
                    <option value="">-- Pilih Layanan Utama --</option>
                    @foreach($services as $srv)
                        <option value="{{ $srv->id }}" {{ old('service_id', $package->service_id) == $srv->id ? 'selected' : '' }}>
                            {{ $srv->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="pkg-grid-2">
                {{-- Nama Paket --}}
                <div style="min-width: 0;">
                    <label class="pkg-label">Nama Opsi Paket <span style="color: red;">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $package->name) }}" required
                           placeholder="Contoh: Basic, Hemat, UI Design Starter"
                           class="pkg-control">
                </div>

                {{-- Subjudul / Keterangan Kontrak --}}
                <div style="min-width: 0;">
                    <label class="pkg-label">Subjudul / Info Kontrak (Opsional)</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $package->subtitle) }}"
                           placeholder="Contoh: (Minimal Kontrak 3 Bulan)"
                           class="pkg-control">
                </div>
            </div>

            <div class="pkg-grid-2">
                {{-- Label Awal Harga --}}
                <div style="min-width: 0;">
                    <label class="pkg-label">Label Awal Harga (Opsional)</label>
                    <input type="text" name="price_prefix" value="{{ old('price_prefix', $package->price_prefix) }}"
                           placeholder="Contoh: Mulai dari (kosongkan jika tetap)"
                           class="pkg-control">
                </div>

                {{-- Nominal Harga --}}
                <div style="min-width: 0;">
                    <label class="pkg-label">Nominal Harga (Tanpa "Rp") <span style="color: red;">*</span></label>
                    <input type="text" name="price" value="{{ old('price', $package->price) }}" required
                           placeholder="Contoh: 750.000"
                           class="pkg-control">
                </div>
            </div>

            {{-- Rincian Fitur --}}
            <div class="pkg-group">
                <label class="pkg-label">
                    Daftar Fitur Paket (1 Fitur per Baris / Tekan Enter) <span style="color: red;">*</span>
                </label>
                <textarea name="features" rows="6" required
                          placeholder="Contoh:&#10;21 Desain Feed&#10;Free Story 1 Desain&#10;Revisi Desain Minor&#10;Konsep Ide Sesuai Permintaan&#10;Garansi Desain"
                          class="pkg-control">{{ old('features', $package->features) }}</textarea>
                <small style="color: #666; display: block; margin-top: 4px;">Setiap baris baru akan otomatis ditampilkan dengan ikon centang oranye di halaman publik.</small>
            </div>

            {{-- Catatan Kaki --}}
            <div class="pkg-group">
                <label class="pkg-label">Catatan Kaki / Syarat (Opsional)</label>
                <input type="text" name="note" value="{{ old('note', $package->note) }}"
                       placeholder="Contoh: *Syarat & ketentuan berlaku"
                       class="pkg-control">
            </div>

            <div class="pkg-grid-3">
                {{-- Urutan Tampil --}}
                <div style="min-width: 0;">
                    <label class="pkg-label">Urutan Tampil <span style="color: red;">*</span></label>
                    <input type="number" name="order_position" min="1" value="{{ old('order_position', $package->order_position ?? 1) }}" required
                           class="pkg-control">
                </div>

                {{-- Status --}}
                <div style="min-width: 0;">
                    <label class="pkg-label">Status <span style="color: red;">*</span></label>
                    <select name="is_active" class="pkg-control">
                        <option value="1" {{ old('is_active', $package->is_active ?? 1) == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $package->is_active ?? 1) == 0 ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                {{-- Paket Populer --}}
                <div>
                    <label class="pkg-checkbox-wrap">
                        <input type="checkbox" name="is_popular" value="1" {{ old('is_popular', $package->is_popular) ? 'checked' : '' }}
                               style="width: 18px; height: 18px; accent-color: #ff6b00; margin: 0;">
                        <span>Tandai Paket Populer</span>
                    </label>
                </div>
            </div>

            <div class="pkg-actions">
                <button type="submit"
                        style="background-color: #ff6b00; color: #fff; font-weight: 600; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer;">
                    {{ $package->exists ? 'Simpan Perubahan' : 'Simpan Paket' }}
                </button>
                <a href="{{ route('admin.beranda.service-packages.index', ['service_id' => $package->service_id]) }}"
                   style="background-color: #e9ecef; color: #333; font-weight: 600; padding: 12px 20px; border-radius: 6px; text-decoration: none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection