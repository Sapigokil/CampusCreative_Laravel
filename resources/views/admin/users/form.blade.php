@extends('layouts.main')

@php
    $isEdit = isset($user) && $user->exists;
    $pageTitle = $isEdit ? 'Edit User' : 'Tambah User';
    $formAction = $isEdit
        ? route('admin.users.update', $user->id)
        : route('admin.users.store');
    $selectedRoles = old('roles', $isEdit ? $user->roles->pluck('id')->toArray() : []);
@endphp

@section('title', $pageTitle . ' | Campus Creative')

@push('styles')
<style>
    .usrf-page {
        padding: 1.75rem 1.5rem 3rem;
        background-color: #f4f6f9;
        min-height: calc(100vh - 65px);
        color: #222529;
    }

    .usrf-container {
        max-width: 860px;
        margin: 0 auto;
    }

    .usrf-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .usrf-header h1 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #222529;
        margin: 0 0 0.25rem;
        letter-spacing: -0.02em;
    }

    .usrf-header p {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0;
    }

    .usrf-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.55rem 1rem;
        border-radius: 10px;
        background-color: #ffffff;
        color: #222529;
        border: 1px solid #cbd5e1;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .usrf-btn-back:hover {
        background-color: #222529;
        color: #ffffff;
        border-color: #222529;
    }

    .usrf-error-box {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.25rem;
        font-size: 0.88rem;
    }

    .usrf-error-box strong {
        display: block;
        margin-bottom: 0.35rem;
    }

    .usrf-error-box ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .usrf-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .usrf-section {
        padding: 1.65rem 1.75rem;
        border-bottom: 1px solid #edf2f7;
    }

    .usrf-section:last-of-type {
        border-bottom: none;
    }

    .usrf-section-head {
        margin-bottom: 1.15rem;
    }

    .usrf-section-head h2 {
        font-size: 0.98rem;
        font-weight: 800;
        color: #222529;
        margin: 0 0 0.2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .usrf-section-head h2 .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #ff6b00;
        display: inline-block;
    }

    .usrf-section-head p {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0;
    }

    .usrf-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.15rem;
    }

    .usrf-field label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #222529;
        margin-bottom: 0.4rem;
    }

    .usrf-req {
        color: #dc2626;
    }

    .usrf-input-wrap {
        position: relative;
    }

    .usrf-input {
        width: 100%;
        box-sizing: border-box;
        padding: 0.68rem 0.9rem;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 0.92rem;
        color: #222529;
        background-color: #f8fafc;
        transition: all 0.15s ease;
        outline: none;
    }

    .usrf-input:focus {
        background-color: #ffffff;
        border-color: #ff6b00;
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.14);
    }

    .usrf-input.is-invalid {
        border-color: #dc2626;
        background-color: #fff5f5;
    }

    .usrf-input.has-toggle {
        padding-right: 2.6rem;
    }

    .usrf-toggle-pw {
        position: absolute;
        top: 50%;
        right: 0.7rem;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 0.2rem;
        font-size: 0.9rem;
    }

    .usrf-toggle-pw:hover {
        color: #222529;
    }

    .usrf-invalid-msg {
        font-size: 0.78rem;
        color: #dc2626;
        margin-top: 0.3rem;
        font-weight: 500;
    }

    .usrf-role-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .usrf-role-card {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 1rem 1.1rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        background-color: #f8fafc;
        cursor: pointer;
        transition: all 0.18s ease;
        margin: 0;
    }

    .usrf-role-card:hover {
        border-color: #94a3b8;
        background-color: #ffffff;
    }

    .usrf-role-card.is-selected,
    .usrf-role-card:has(input:checked) {
        border-color: #ff6b00;
        background-color: #fff8f3;
        box-shadow: 0 2px 10px rgba(255, 107, 0, 0.1);
    }

    .usrf-role-card input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: #ff6b00;
        cursor: pointer;
        flex-shrink: 0;
    }

    .usrf-role-name {
        display: block;
        font-size: 0.92rem;
        font-weight: 800;
        color: #222529;
        margin-bottom: 0.15rem;
    }

    .usrf-role-desc {
        display: block;
        font-size: 0.8rem;
        color: #64748b;
        line-height: 1.45;
    }

    .usrf-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 0.75rem;
        padding: 1.15rem 1.75rem;
        background-color: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .usrf-btn-cancel {
        display: inline-flex;
        align-items: center;
        padding: 0.65rem 1.25rem;
        border-radius: 10px;
        background-color: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .usrf-btn-cancel:hover {
        background-color: #e2e8f0;
        color: #222529;
    }

    .usrf-btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.65rem 1.5rem;
        border-radius: 10px;
        background-color: #ff6b00;
        color: #ffffff;
        border: none;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(255, 107, 0, 0.25);
        transition: all 0.2s ease;
    }

    .usrf-btn-submit:hover {
        background-color: #e05e00;
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .usrf-page {
            padding: 1.25rem 1rem 2.5rem;
        }
        .usrf-section {
            padding: 1.3rem 1.15rem;
        }
        .usrf-grid,
        .usrf-role-grid {
            grid-template-columns: 1fr;
        }
        .usrf-footer {
            padding: 1rem 1.15rem;
            flex-direction: column-reverse;
        }
        .usrf-btn-cancel,
        .usrf-btn-submit {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="usrf-page">
    <div class="usrf-container">
        <div class="usrf-header">
            <div>
                <h1>{{ $pageTitle }}</h1>
                <p>
                    {{ $isEdit ? 'Perbarui informasi akun dan role akses untuk ' . $user->name . '.' : 'Buat akun baru dan tentukan role akses di sistem CMS.' }}
                </p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="usrf-btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        @if($errors->any())
            <div class="usrf-error-box">
                <strong>Periksa kembali input berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $formAction }}" method="POST" class="usrf-card">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            {{-- Bagian 1: Informasi Akun --}}
            <div class="usrf-section">
                <div class="usrf-section-head">
                    <h2><span class="dot"></span> Informasi Akun</h2>
                    <p>Data identitas utama yang digunakan untuk login dan tampilan penulis artikel.</p>
                </div>

                <div class="usrf-grid">
                    <div class="usrf-field">
                        <label for="name">Nama Lengkap <span class="usrf-req">*</span></label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="usrf-input @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               placeholder="Contoh: Budi Santoso"
                               required>
                        @error('name')
                            <div class="usrf-invalid-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="usrf-field">
                        <label for="email">Alamat Email <span class="usrf-req">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="usrf-input @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}"
                               placeholder="contoh@campus.web.id"
                               required>
                        @error('email')
                            <div class="usrf-invalid-msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Bagian 2: Keamanan Password --}}
            <div class="usrf-section">
                <div class="usrf-section-head">
                    <h2><span class="dot"></span> Keamanan Password</h2>
                    <p>{{ $isEdit ? 'Kosongkan kedua kolom di bawah jika tidak ingin mengubah password.' : 'Gunakan minimal 8 karakter kombinasi huruf dan angka.' }}</p>
                </div>

                <div class="usrf-grid">
                    <div class="usrf-field">
                        <label for="password">
                            Password
                            @if(!$isEdit)<span class="usrf-req">*</span>@endif
                        </label>
                        <div class="usrf-input-wrap">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="usrf-input has-toggle @error('password') is-invalid @enderror"
                                   placeholder="{{ $isEdit ? 'Kosongkan jika tidak diganti' : 'Minimal 8 karakter' }}"
                                   {{ $isEdit ? '' : 'required' }}>
                            <button type="button" class="usrf-toggle-pw" onclick="togglePw('password', this)" aria-label="Tampilkan password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="usrf-invalid-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="usrf-field">
                        <label for="password_confirmation">
                            Konfirmasi Password
                            @if(!$isEdit)<span class="usrf-req">*</span>@endif
                        </label>
                        <div class="usrf-input-wrap">
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="usrf-input has-toggle"
                                   placeholder="Ulangi password"
                                   {{ $isEdit ? '' : 'required' }}>
                            <button type="button" class="usrf-toggle-pw" onclick="togglePw('password_confirmation', this)" aria-label="Tampilkan konfirmasi password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian 3: Role & Hak Akses --}}
            <div class="usrf-section">
                <div class="usrf-section-head">
                    <h2><span class="dot"></span> Role &amp; Hak Akses <span class="usrf-req">*</span></h2>
                    <p>Pilih minimal satu role untuk menentukan menu dan fitur yang dapat diakses user.</p>
                </div>

                @error('roles')
                    <div class="usrf-invalid-msg" style="margin-bottom: 0.75rem;">{{ $message }}</div>
                @enderror

                <div class="usrf-role-grid">
                    @forelse($roles as $role)
                        @php $checked = in_array($role->id, $selectedRoles); @endphp
                        <label class="usrf-role-card {{ $checked ? 'is-selected' : '' }}">
                            <input type="checkbox"
                                   name="roles[]"
                                   value="{{ $role->id }}"
                                   {{ $checked ? 'checked' : '' }}
                                   onchange="this.closest('.usrf-role-card').classList.toggle('is-selected', this.checked)">
                            <span>
                                <span class="usrf-role-name">{{ $role->name }}</span>
                                @if($role->description)
                                    <span class="usrf-role-desc">{{ $role->description }}</span>
                                @endif
                            </span>
                        </label>
                    @empty
                        <div style="grid-column: 1 / -1; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 1rem; border-radius: 10px; font-size: 0.88rem;">
                            Belum ada data role. Jalankan <code>php artisan db:seed --class=RolePermissionSeeder</code> terlebih dahulu.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="usrf-footer">
                <a href="{{ route('admin.users.index') }}" class="usrf-btn-cancel">Batal</a>
                <button type="submit" class="usrf-btn-submit">
                    <i class="fas fa-save"></i>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan User' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePw(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        } else {
            input.type = 'password';
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    }
</script>
@endpush