@extends('layouts.app')

@section('content')
    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">

            <i class="ti tabler-circle-check me-2"></i>

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <i class="ti tabler-alert-circle me-2"></i>

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>
    @endif

    {{-- Header --}}
    <div class="card mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>

                    <h4 class="mb-1">
                        <i class="ti tabler-file-description me-2"></i>
                        Manajemen Surat
                    </h4>

                    <small class="text-muted">
                        Kelola pembuatan dan persetujuan surat warga.
                    </small>

                </div>

            </div>

        </div>

    </div>

    {{-- Table Card --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                <i class="ti tabler-files me-2"></i>
                Daftar Surat
            </h5>

        </div>

        <div class="card-body">

            {{-- Search --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <div>

                    <form method="GET" class="d-flex align-items-center gap-2">

                        <label class="small fw-semibold mb-0">
                            Show
                        </label>

                        <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">

                            @foreach ([10, 25, 50] as $size)
                                <option value="{{ $size }}"
                                    {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach

                        </select>

                        <span class="small">entries</span>

                        <input type="hidden" name="search" value="{{ request('search') }}">

                    </form>

                </div>

                <div>

                    <form method="GET" class="d-flex align-items-center gap-2">

                        <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">

                        <span class="small fw-semibold">
                            Search
                        </span>

                        <input type="search" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm" placeholder="Cari nama, NIK, email...">

                    </form>

                </div>

            </div>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-active">

                        <tr>

                            <th width="60">#</th>
                            <th>Nama Pengaju</th>
                            <th>NIK</th>
                            <th>Status Surat</th>
                            <th width="220">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($surats as $i => $surat)
                            @php
                                $status = $surat->surat->status ?? 'belum dibuat';

                                $statusClass = match ($status) {
                                    'menunggu' => 'bg-label-warning',
                                    'disetujui' => 'bg-label-success',
                                    'ditolak' => 'bg-label-danger',
                                    default => 'bg-label-secondary',
                                };
                            @endphp

                            <tr>

                                <td class="text-muted">
                                    {{ $surats->firstItem() + $i }}
                                </td>

                                {{-- Nama --}}
                                <td>

                                    <div class="d-flex align-items-center">

                                        <div class="avatar avatar-sm me-3">

                                            <span class="avatar-initial rounded-circle bg-label-primary">

                                                {{ strtoupper(substr(optional($surat->user)->name ?? 'U', 0, 1)) }}

                                            </span>

                                        </div>

                                        <div>

                                            <div class="fw-semibold">
                                                {{ optional($surat->user)->name ?? '-' }}
                                            </div>

                                            <small class="text-muted">
                                                Pengajuan #{{ $surat->id }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                {{-- NIK --}}
                                <td>
                                    {{ optional($surat->user)->nik ?? '-' }}
                                </td>

                                {{-- Status --}}
                                <td>

                                    <span class="badge {{ $statusClass }}">
                                        {{ ucfirst($status) }}
                                    </span>

                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex gap-1 flex-wrap">

                                        @if (isset($surat->surat->status))
                                            {{-- Edit --}}
                                            @if ($surat->surat->status != 'disetujui')
                                                @can('update', $surat->surat)
                                                    <a href="{{ route('surats.edit', $surat->surat->id) }}"
                                                        class="btn btn-sm btn-icon btn-label-warning">

                                                        <i class="ti tabler-edit"></i>

                                                    </a>
                                                @endcan
                                            @endif

                                            {{-- View --}}
                                            @can('view', $surat->surat)
                                                <a href="{{ route('surats.show', $surat->surat->id) }}"
                                                    class="btn btn-sm btn-icon btn-label-info">

                                                    <i class="ti tabler-eye"></i>

                                                </a>
                                            @endcan

                                            {{-- Download --}}
                                            @if (Auth::user()->role == 'admin' && $surat->surat->status == 'disetujui')
                                                <a href="{{ route('surats.download', $surat->surat->id) }}"
                                                    class="btn btn-sm btn-icon btn-label-success">

                                                    <i class="ti tabler-download"></i>

                                                </a>
                                            @endif

                                            {{-- Delete --}}
                                            @if ($surat->surat->status == 'menunggu')
                                                @can('delete', $surat->surat)
                                                    <form action="{{ route('surats.destroy', $surat->surat->id) }}"
                                                        method="POST" onsubmit="return confirm('Hapus surat ini?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-sm btn-icon btn-label-danger">

                                                            <i class="ti tabler-trash"></i>

                                                        </button>

                                                    </form>
                                                @endcan
                                            @endif
                                        @else
                                            {{-- Create --}}
                                            @can('create', App\Models\Surat::class)
                                                <a href="{{ route('surats.create', $surat) }}" class="btn btn-sm btn-primary">

                                                    <i class="ti tabler-plus me-1"></i>
                                                    Buat Surat

                                                </a>
                                            @endcan
                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-5">

                                    <i class="ti tabler-file-off fs-1 text-muted"></i>

                                    <div class="mt-2 text-muted">
                                        Tidak ada data surat ditemukan.
                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Footer --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <div>

                    Showing

                    {{ $surats->firstItem() ?? 0 }}

                    -

                    {{ $surats->lastItem() ?? 0 }}

                    of

                    {{ $surats->total() }}

                    records

                </div>

                <div>

                    {{ $surats->onEachSide(1)->links() }}

                </div>

            </div>

        </div>

    </div>
@endsection
