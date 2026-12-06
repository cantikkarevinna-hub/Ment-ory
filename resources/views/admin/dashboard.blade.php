@extends('layouts.app')

@section('title', 'Panel Admin QC')

@section('content')
<style>
    .admin-filter-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .admin-filter-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important;
    }
    .admin-filter-card:active {
        transform: translateY(-1px);
        box-shadow: 0 .25rem .5rem rgba(0,0,0,.1) !important;
    }
    .admin-filter-card.is-active {
        border: 2px solid #557cb8;
    }
    .admin-summary-card {
        min-height: 0;
        padding: 16px 24px;
    }
</style>

<div class="main-banner d-flex justify-content-between align-items-center mb-4 p-4 rounded-4">
    <div>
        <h2 class="fw-bold m-0 text-white text-decoration-underline" style="text-underline-offset: 8px;">Panel Admin QC</h2>
    </div>
    @include('partials.profile-button')
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-reset d-block">
            <div class="content-card admin-summary-card admin-filter-card shadow-sm {{ $roleFilter === null ? 'is-active' : '' }}" @if($roleFilter === null) aria-current="page" @endif>
                <div class="text-secondary small fw-bold">AKUN TERDAFTAR</div>
                <div class="fs-2 fw-bold text-dark">{{ $accountCount }}</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.dashboard', ['role' => 'admin']) }}" class="text-decoration-none text-reset d-block">
            <div class="content-card admin-summary-card admin-filter-card shadow-sm {{ $roleFilter === 'admin' ? 'is-active' : '' }}" @if($roleFilter === 'admin') aria-current="page" @endif>
                <div class="text-secondary small fw-bold">ADMIN</div>
                <div class="fs-2 fw-bold text-dark">{{ $adminCount }}</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.dashboard', ['role' => 'member']) }}" class="text-decoration-none text-reset d-block">
            <div class="content-card admin-summary-card admin-filter-card shadow-sm {{ $roleFilter === 'member' ? 'is-active' : '' }}" @if($roleFilter === 'member') aria-current="page" @endif>
                <div class="text-secondary small fw-bold">ANGGOTA</div>
                <div class="fs-2 fw-bold text-dark">{{ $memberCount }}</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('inventory.jadwal') }}" class="text-decoration-none text-reset d-block">
            <div class="content-card admin-summary-card admin-filter-card shadow-sm">
                <div class="text-secondary small fw-bold">AGENDA QC</div>
                <div class="fs-2 fw-bold text-dark">{{ $eventCount }}</div>
            </div>
        </a>
    </div>
</div>

<div class="content-card mb-4">
    <h4 class="fw-bold text-dark mb-3">Tambah Akun Anggota</h4>
    <form action="{{ route('admin.members.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label for="member-name" class="form-label">Nama</label>
                <input id="member-name" type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-4">
                <label for="member-email" class="form-label">Email</label>
                <input id="member-email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="col-md-4">
                <label for="member-password" class="form-label">Password (minimal 12 karakter)</label>
                <input id="member-password" type="password" name="password" class="form-control" minlength="12" required>
            </div>
            <div class="col-md-4">
                <label for="member-password-confirmation" class="form-label">Konfirmasi password</label>
                <input id="member-password-confirmation" type="password" name="password_confirmation" class="form-control" minlength="12" required>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn text-white" style="background-color: #557cb8;">Tambah Akun Anggota</button>
            </div>
        </div>
    </form>
</div>

<div class="content-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                @if($roleFilter === 'admin')
                    Akun admin
                @elseif($roleFilter === 'member')
                    Akun anggota
                @else
                    Akun yang terdaftar
                @endif
            </h4>
            <p class="text-secondary small mb-0">
                @if($roleFilter === 'admin')
                    Menampilkan akun dengan peran admin.
                @elseif($roleFilter === 'member')
                    Menampilkan akun dengan peran anggota.
                @else
                    Akun anggota dibuat saat mendaftar. Email dipakai sebagai identitas login.
                @endif
            </p>
        </div>
        <div class="d-flex gap-2 admin-links">
            @if($roleFilter !== null)
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Lihat semua akun</a>
            @endif
            <a href="{{ route('inventory.data') }}" class="btn btn-outline-primary btn-sm">Pantau inventaris</a>
            <a href="{{ route('inventory.laporan') }}" class="btn btn-outline-primary btn-sm">Lihat laporan</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="text-secondary small">
                    <th>Nama</th>
                    <th>Email login</th>
                    <th>Peran</th>
                    <th>Lokasi tugas</th>
                    <th>Nomor telepon</th>
                    <th>Terdaftar</th>
                    <th>Login terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->isAdmin() ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                {{ $user->isAdmin() ? 'Admin' : 'Anggota' }}
                            </span>
                        </td>
                        <td>{{ $user->location ?: 'Belum diisi' }}</td>
                        <td>{{ $user->phone ?: 'Belum diisi' }}</td>
                        <td>{{ $user->created_at?->copy()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') ?? '-' }} WIB</td>
                        <td>{{ $user->last_login_at?->copy()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') ?? 'Belum pernah login' }}{{ $user->last_login_at ? ' WIB' : '' }}</td>
                        <td>
                            @if($user->role === 'member')
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#resetPasswordModal{{ $user->id }}">Reset Password</button>
                                <div class="modal fade" id="resetPasswordModal{{ $user->id }}" tabindex="-1" aria-labelledby="resetPasswordModalLabel{{ $user->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('admin.members.password.update', $user) }}" method="POST" class="modal-content">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold" id="resetPasswordModalLabel{{ $user->id }}">Reset Password Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <div class="mb-3">
                                                    <label for="reset-password-{{ $user->id }}" class="form-label">Password baru (minimal 12 karakter)</label>
                                                    <input id="reset-password-{{ $user->id }}" type="password" name="password" class="form-control" minlength="12" required>
                                                </div>
                                                <div>
                                                    <label for="reset-password-confirmation-{{ $user->id }}" class="form-label">Konfirmasi password baru</label>
                                                    <input id="reset-password-confirmation-{{ $user->id }}" type="password" name="password_confirmation" class="form-control" minlength="12" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Reset Password</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">Belum ada akun terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection
