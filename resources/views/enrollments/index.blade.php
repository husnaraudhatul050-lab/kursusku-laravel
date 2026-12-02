@extends('layouts.app')

@section('title', 'Daftar Enrollment')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 style="font-weight:700;color:#212529;">Daftar Enrollment</h1>
            <small class="text-muted">Data diambil dari MySQL melalui Eloquent.</small>
        </div>
        <a href="{{ route('enrollments.create') }}" class="btn text-white"
           style="background:#d63384;border:none;font-weight:600;">
            + Tambah Enrollment
        </a>
    </div>

    {{-- Flash Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert"
             style="border-radius:10px;">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Flash Error (penting: controller kirim errors saat duplikat) --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert"
             style="border-radius:10px;">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form Search & Filter --}}
    <form method="GET" action="{{ route('enrollments.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="search" id="live-search" name="q" value="{{ $search ?? '' }}"
                   class="form-control" placeholder="Cari nama participant atau course">
        </div>
        <div class="col-md-3">
            <select id="status-filter" name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="Aktif"      @selected(($status ?? '') === 'Aktif')>Aktif</option>
                <option value="Selesai"    @selected(($status ?? '') === 'Selesai')>Selesai</option>
                <option value="Dibatalkan" @selected(($status ?? '') === 'Dibatalkan')>Dibatalkan</option>
                <option value="registered" @selected(($status ?? '') === 'registered')>Registered</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn text-white" style="background:#d63384;border:none;">Cari</button>
            <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive" style="background:white;border-radius:14px;border:1px solid #f1d6e4;overflow:hidden;">
        <table class="table table-striped align-middle mb-0">
            <thead style="background:#fce4ec;">
                <tr>
                    <th style="color:#d63384;">ID</th>
                    <th style="color:#d63384;">Course</th>
                    <th style="color:#d63384;">Participant</th>
                    <th style="color:#d63384;">Email</th>
                    <th style="color:#d63384;">Tanggal Daftar</th>
                    <th style="color:#d63384;">Status</th>
                    <th style="color:#d63384;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td><strong>{{ $enrollment->id }}</strong></td>
                        <td>{{ $enrollment->course->name ?? '-' }}</td>
                        <td>{{ $enrollment->participant->name ?? '-' }}</td>
                        <td class="text-muted">{{ $enrollment->participant->email ?? '-' }}</td>
                        <td>{{ $enrollment->created_at ? $enrollment->created_at->format('d/m/Y') : '-' }}</td>
                        <td>
                            {{-- ✅ Badge PINTAR: cover semua varian status --}}
                            @php
                                $st = strtolower((string) $enrollment->status);
                                $color = match(true) {
                                    in_array($st, ['aktif','active'])          => 'bg-success',
                                    in_array($st, ['selesai','done','completed']) => 'bg-info text-dark',
                                    in_array($st, ['dibatalkan','cancel','cancelled']) => 'bg-danger',
                                    in_array($st, ['registered','pendaftar']) => 'bg-primary',
                                    default                                    => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $color }}" style="min-width:75px;text-align:center;">
                                {{ $enrollment->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('enrollments.show', $enrollment) }}"
                               class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('enrollments.edit', $enrollment) }}"
                               class="btn btn-sm btn-outline-warning">Edit</a>
                            <form action="{{ route('enrollments.destroy', $enrollment) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus enrollment ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada enrollment yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Info + Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">
            Menampilkan {{ $enrollments->firstItem() ?? 0 }}–{{ $enrollments->lastItem() ?? 0 }}
            dari {{ $enrollments->total() }} enrollment
        </small>
        <div>
            {{ $enrollments->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection