@extends('layouts.app')

@section('title', 'Daftar Participant')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 style="font-weight:700;color:#212529;">Daftar Participant</h1>
            <small class="text-muted">Data diambil dari MySQL melalui Eloquent.</small>
        </div>
        <a href="{{ route('public.register') }}" target="_blank" class="btn text-white"
           style="background:#d63384;border:none;font-weight:600;">
            + Tambah Participant (Form Publik)
        </a>
    </div>

    {{-- Flash Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:10px;">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form Search & Filter --}}
    <form method="GET" action="{{ route('participants.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ $search ?? '' }}"
                   class="form-control" placeholder="Cari nama atau email participant">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="Aktif"   @selected(($status ?? '') === 'Aktif')>Aktif</option>
                <option value="Nonaktif" @selected(($status ?? '') === 'Nonaktif')>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn text-white" style="background:#d63384;border:none;">Cari</button>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive" style="background:white;border-radius:14px;border:1px solid #f1d6e4;overflow:hidden;">
        <table class="table table-striped align-middle mb-0">
            <thead style="background:#fce4ec;">
                <tr>
                    <th style="color:#d63384;">#</th>
                    <th style="color:#d63384;">Foto</th>
                    <th style="color:#d63384;">Nama</th>
                    <th style="color:#d63384;">Email</th>
                    <th style="color:#d63384;">No. HP</th>
                    <th style="color:#d63384;">Status</th>
                    <th style="color:#d63384;">Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($participants as $participant)
                    <tr>
                        <td>{{ $loop->iteration + ($participants->currentPage() - 1) * $participants->perPage() }}</td>
                        <td>
                            @if($participant->foto)
                                <img src="{{ asset('storage/' . $participant->foto) }}"
                                     alt="{{ $participant->name }}"
                                     style="width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid #f1d6e4;">
                            @else
                                <div style="width:48px;height:48px;border-radius:50%;background:#fce4ec;color:#d63384;display:flex;align-items:center;justify-content:center;font-weight:700;">
                                    {{ strtoupper(substr($participant->name ?? '?', 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $participant->name ?? '-' }}</strong></td>
                        <td class="text-muted">{{ $participant->email ?? '-' }}</td>
                        <td>{{ $participant->phone ?? '-' }}</td>
                        <td>
                            @php
                                $st = strtolower((string) $participant->status);
                                $color = match(true) {
                                    in_array($st, ['aktif','active'])    => 'bg-success',
                                    in_array($st, ['nonaktif','inactive']) => 'bg-secondary',
                                    default                              => 'bg-primary',
                                };
                            @endphp
                            <span class="badge {{ $color }}" style="min-width:70px;text-align:center;">
                                {{ $participant->status ?? 'Aktif' }}
                            </span>
                        </td>
                        <td>{{ $participant->created_at ? $participant->created_at->format('d/m/Y') : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada participant yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Info + Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">
            Menampilkan {{ $participants->firstItem() ?? 0 }}–{{ $participants->lastItem() ?? 0 }}
            dari {{ $participants->total() }} participant
        </small>
        <div>
            {{ $participants->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection