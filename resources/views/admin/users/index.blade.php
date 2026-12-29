@extends('layouts.main')

@section('title', 'Manajemen User | Campus Creative')

@push('styles')
<style>
    .usr-page {
        padding: 1.75rem 1.5rem 3rem;
        background-color: #f4f6f9;
        min-height: calc(100vh - 65px);
        color: #222529;
    }

    .usr-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .usr-title-wrap h1 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #222529;
        margin: 0 0 0.25rem;
        letter-spacing: -0.02em;
    }

    .usr-title-wrap p {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0;
    }

    .usr-count-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.65rem;
        border-radius: 999px;
        background-color: #fff3eb;
        color: #c2410c;
        border: 1px solid #ffd8bd;
        font-size: 0.78rem;
        font-weight: 700;
        margin-left: 0.5rem;
        vertical-align: middle;
    }

    .usr-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background-color: #ff6b00;
        color: #ffffff !important;
        padding: 0.65rem 1.2rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(255, 107, 0, 0.25);
        transition: all 0.2s ease;
    }

    .usr-btn-primary:hover {
        background-color: #e05e00;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(255, 107, 0, 0.32);
    }

    .usr-alert {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: 0.85rem 1.15rem;
        border-radius: 10px;
        margin-bottom: 1.25rem;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .usr-alert-success {
        background-color: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .usr-alert-error {
        background-color: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .usr-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .usr-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .usr-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 680px;
    }

    .usr-table thead th {
        background-color: #222529;
        color: #f8fafc;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.95rem 1.25rem;
        text-align: left;
        border-bottom: 2px solid #ff6b00;
    }

    .usr-table thead th.text-right {
        text-align: right;
    }

    .usr-table tbody tr {
        border-bottom: 1px solid #edf2f7;
        transition: background-color 0.15s ease;
    }

    .usr-table tbody tr:last-child {
        border-bottom: none;
    }

    .usr-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .usr-table tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        font-size: 0.9rem;
        color: #334155;
    }

    .usr-identity {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .usr-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9rem;
        flex-shrink: 0;
        color: #ffffff;
        background: linear-gradient(135deg, #222529 0%, #3d434b 100%);
    }

    .usr-avatar.is-admin {
        background: linear-gradient(135deg, #ff6b00 0%, #e05e00 100%);
    }

    .usr-name-row {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-weight: 700;
        color: #222529;
        line-height: 1.3;
    }

    .usr-email {
        font-size: 0.82rem;
        color: #64748b;
        margin-top: 0.1rem;
    }

    .usr-self-tag {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.15rem 0.45rem;
        border-radius: 6px;
        background-color: #e2e8f0;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .usr-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.7rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        margin-right: 0.35rem;
        margin-bottom: 0.2rem;
    }

    .usr-role-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .usr-role-admin {
        background-color: #fff3eb;
        color: #c2410c;
        border: 1px solid #ffd8bd;
    }

    .usr-role-admin::before {
        background-color: #ff6b00;
    }

    .usr-role-publisher {
        background-color: #f1f5f9;
        color: #1e293b;
        border: 1px solid #cbd5e1;
    }

    .usr-role-publisher::before {
        background-color: #222529;
    }

    .usr-date {
        font-size: 0.84rem;
        color: #64748b;
        white-space: nowrap;
    }

    .usr-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .usr-btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.42rem 0.8rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        color: #222529;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .usr-btn-action:hover {
        border-color: #222529;
        background-color: #222529;
        color: #ffffff;
    }

    .usr-btn-delete {
        border-color: #fecaca;
        background-color: #fff5f5;
        color: #dc2626;
    }

    .usr-btn-delete:hover {
        border-color: #dc2626;
        background-color: #dc2626;
        color: #ffffff;
    }

    .usr-empty {
        text-align: center;
        padding: 3.5rem 1.5rem;
        color: #64748b;
    }

    .usr-empty strong {
        display: block;
        color: #222529;
        font-size: 1rem;
        margin-bottom: 0.35rem;
    }

    @media (max-width: 640px) {
        .usr-page {
            padding: 1.25rem 1rem 2.5rem;
        }
        .usr-btn-primary {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="usr-page">
    <div class="usr-header">
        <div class="usr-title-wrap">
            <h1>
                Manajemen User
                <span class="usr-count-pill">{{ $users->count() }} Akun</span>
            </h1>
            <p>Kelola akun pengguna dan atur hak akses role Admin maupun Publisher.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="usr-btn-primary">
            <i class="fas fa-plus"></i>
            <span>Tambah User</span>
        </a>
    </div>

    @if(session('success'))
        <div class="usr-alert usr-alert-success" role="alert">
            <span><i class="fas fa-check-circle me-1"></i> {{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="background:none;border:none;font-size:1.1rem;cursor:pointer;color:inherit;" onclick="this.parentElement.remove();">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="usr-alert usr-alert-error" role="alert">
            <span><i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="background:none;border:none;font-size:1.1rem;cursor:pointer;color:inherit;" onclick="this.parentElement.remove();">&times;</button>
        </div>
    @endif

    <div class="usr-card">
        <div class="usr-table-wrap">
            <table class="usr-table">
                <thead>
                    <tr>
                        <th style="width: 56px;">No</th>
                        <th>Pengguna</th>
                        <th>Role &amp; Akses</th>
                        <th>Terdaftar</th>
                        <th class="text-right" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        @php
                            $isAdminUser = $user->roles->contains('slug', 'admin');
                            $initials = collect(explode(' ', trim($user->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <tr>
                            <td style="color: #94a3b8; font-weight: 600;">{{ $index + 1 }}</td>
                            <td>
                                <div class="usr-identity">
                                    <div class="usr-avatar {{ $isAdminUser ? 'is-admin' : '' }}">
                                        {{ $initials ?: 'U' }}
                                    </div>
                                    <div>
                                        <div class="usr-name-row">
                                            <span>{{ $user->name }}</span>
                                            @if($user->id === auth()->id())
                                                <span class="usr-self-tag">Anda</span>
                                            @endif
                                        </div>
                                        <div class="usr-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @forelse($user->roles as $role)
                                    <span class="usr-role-badge {{ $role->slug === 'admin' ? 'usr-role-admin' : 'usr-role-publisher' }}">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span style="color: #94a3b8; font-size: 0.82rem; font-style: italic;">Belum ada role</span>
                                @endforelse
                            </td>
                            <td class="usr-date">
                                {{ optional($user->created_at)->format('d M Y') }}
                            </td>
                            <td style="text-align: right;">
                                <div class="usr-actions">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="usr-btn-action">
                                        <i class="fas fa-pen" style="font-size: 0.72rem;"></i>
                                        <span>Edit</span>
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}"
                                              method="POST"
                                              style="margin: 0;"
                                              onsubmit="return confirm('Yakin ingin menghapus user {{ addslashes($user->name) }} secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="usr-btn-action usr-btn-delete">
                                                <i class="fas fa-trash" style="font-size: 0.72rem;"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="usr-empty">
                                    <strong>Belum ada data user</strong>
                                    <span>Klik tombol "Tambah User" di kanan atas untuk membuat akun baru.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection