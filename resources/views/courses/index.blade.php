@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<div class="container mt-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1>Daftar Kursus</h1>
            <small class="text-muted">Data diambil dari MySQL melalui Eloquent.</small>
        </div>
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Tambah Kursus
        </a>
        @endif
    </div>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form Search & Filter --}}
    <form method="GET" action="{{ route('courses.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="search" id="live-search" name="q" value="{{ $search ?? '' }}"
                   class="form-control" placeholder="Cari kode atau nama kursus">
        </div>
        <div class="col-md-3">
            <select id="status-filter" name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="Open"   @selected(($status ?? '') === 'Open')>Open</option>
                <option value="Closed" @selected(($status ?? '') === 'Closed')>Closed</option>
                <option value="Draft"  @selected(($status ?? '') === 'Draft')>Draft</option>
                <option value="Active" @selected(($status ?? '') === 'Active')>Active</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Biaya</th>
                    <th>Kuota</th>
                    <th>Mulai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->name }}</td>
                        {{-- PERBAIKAN: gunakan fee, bukan biaya --}}
                        <td>Rp{{ number_format($course->fee ?? 0, 0, ',', '.') }}</td>
                        {{-- PERBAIKAN: gunakan quota, bukan kuota --}}
                        <td>{{ $course->quota ?? '-' }}</td>
                        {{-- PERBAIKAN: gunakan start_date, bukan mulai --}}
                        <td>
                            @if($course->start_date)
                                {{ \Carbon\Carbon::parse($course->start_date)->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <span class="badge
                                @if($course->status === 'Open') bg-success
                                @elseif($course->status === 'Closed') bg-danger
                                @elseif($course->status === 'Draft') bg-secondary
                                @elseif($course->status === 'Active') bg-primary
                                @else bg-warning
                                @endif">
                                {{ $course->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-info">Detail</a>

                            {{-- Tombol Edit & Hapus hanya untuk Admin --}}
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada kursus yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($courses instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">
            Menampilkan {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }}
            dari {{ $courses->total() }} kursus
        </small>
        {{ $courses->links() }}
    </div>
    @endif

</div>
@endsection