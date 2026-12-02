@extends('layouts.app')

@section('title', 'Akun Staff')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 style="font-weight:700;color:#212529;">Akun Staff</h1>
            <small class="text-muted">Data user (Admin & Operator) dari MySQL via Eloquent.</small>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">← Kembali</a>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:10px;">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel --}}
    <div class="table-responsive" style="background:white;border-radius:14px;border:1px solid #f1d6e4;overflow:hidden;">
        <table class="table table-striped align-middle mb-0">
            <thead style="background:#fce4ec;">
                <tr>
                    <th style="color:#d63384;">#</th>
                    <th style="color:#d63384;">Nama</th>
                    <th style="color:#d63384;">Email</th>
                    <th style="color:#d63384;">Role</th>
                    <th style="color:#d63384;">Status</th>
                    <th style="color:#d63384;">Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td><strong>{{ $loop->iteration }}</strong></td>
                        <td>{{ $user->nama_lengkap ?? $user->name }}</td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>
                            @php
                                $role = strtolower((string) $user->role);
                                $color = match(true) {
                                    $role === 'admin'    => 'bg-danger',
                                    $role === 'operator' => 'bg-primary',
                                    default              => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $color }}" style="min-width:80px;text-align:center;">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ ($user->status ?? 'Aktif') === 'Aktif' ? 'bg-success' : 'bg-secondary' }}"
                                  style="min-width:70px;text-align:center;">
                                {{ $user->status ?? 'Aktif' }}
                            </span>
                        </td>
                        <td>{{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <small class="text-muted mt-2 d-block">
        Total: {{ $users->count() }} akun staff (Admin + Operator).
    </small>

</div>
@endsection