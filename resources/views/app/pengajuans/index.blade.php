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
                        Pengajuan Surat
                    </h4>

                    <small class="text-muted">
                        Kelola seluruh pengajuan surat masyarakat.
                    </small>

                </div>

                @can('create', App\Models\Pengajuan::class)
                    <a href="{{ route('pengajuans.create') }}" class="btn btn-primary">

                        <i class="ti tabler-plus me-2"></i>
                        Buat Pengajuan

                    </a>
                @endcan

            </div>

        </div>

    </div>

    {{-- Table --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                <i class="ti tabler-files me-2"></i>
                Daftar Pengajuan
            </h5>

        </div>

        <div class="card-body">

            {{-- Search & Entries --}}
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

                        <span class="small">
                            entries
                        </span>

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
                            class="form-control form-control-sm" placeholder="Cari pengajuan...">

                    </form>

                </div>

            </div>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-active">

                        <tr>

                            <th width="60">#</th>

                            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'kepdes')
                                <th>Pengaju</th>
                                <th>NIK</th>
                            @endif

                            <th>Jenis Surat</th>
                            <th>Lampiran</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th width="180">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pengajuans as $i => $pengajuan)
                            @php

                                $statusClass = match ($pengajuan->status) {
                                    'menunggu' => 'bg-label-warning',
                                    'disetujui' => 'bg-label-success',
                                    'ditolak' => 'bg-label-danger',
                                    default => 'bg-label-secondary',
                                };

                            @endphp

                            <tr>

                                <td class="text-muted">
                                    {{ $pengajuans->firstItem() + $i }}
                                </td>

                                @if (Auth::user()->role == 'admin' || Auth::user()->role == 'kepdes')
                                    <td>

                                        <div class="d-flex align-items-center">

                                            <div class="avatar avatar-sm me-3">

                                                <span class="avatar-initial rounded-circle bg-label-primary">

                                                    {{ strtoupper(substr(optional($pengajuan->user)->name ?? 'U', 0, 1)) }}

                                                </span>

                                            </div>

                                            <div>

                                                <div class="fw-semibold">
                                                    {{ optional($pengajuan->user)->name ?? '-' }}
                                                </div>

                                                <small class="text-muted">
                                                    ID #{{ $pengajuan->user_id }}
                                                </small>

                                            </div>

                                        </div>

                                    </td>

                                    <td>
                                        {{ optional($pengajuan->user)->nik ?? '-' }}
                                    </td>
                                @endif

                                {{-- Jenis Surat --}}
                                <td>

                                    <span class="badge bg-label-info">
                                        {{ optional($pengajuan->jenisPengajuan)->kode ?? '-' }}
                                    </span>

                                </td>

                                {{-- Lampiran --}}
                                <td>

                                    <x-partials.thumbnail
                                        src="{{ $pengajuan->data ? Storage::url($pengajuan->data) : '' }}" />

                                </td>

                                {{-- Keperluan --}}
                                <td>

                                    <div style="max-width:250px;">
                                        {{ Str::limit($pengajuan->keperluan, 60) }}
                                    </div>

                                </td>

                                {{-- Status --}}
                                <td>

                                    <span class="badge {{ $statusClass }}">
                                        {{ ucfirst($pengajuan->status) }}
                                    </span>

                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex gap-1">

                                        @can('view', $pengajuan)
                                            <a href="{{ route('pengajuans.show', $pengajuan) }}"
                                                class="btn btn-sm btn-icon btn-label-info">

                                                <i class="ti tabler-eye"></i>

                                            </a>
                                        @endcan

                                        @if ($pengajuan->status == 'menunggu' || $pengajuan->status == 'ditolak')
                                            @can('update', $pengajuan)
                                                <a href="{{ route('pengajuans.edit', $pengajuan) }}"
                                                    class="btn btn-sm btn-icon btn-label-warning">

                                                    <i class="ti tabler-edit"></i>

                                                </a>
                                            @endcan
                                        @endif

                                        @if ($pengajuan->status == 'menunggu')
                                            @can('delete', $pengajuan)
                                                <form action="{{ route('pengajuans.destroy', $pengajuan) }}" method="POST"
                                                    onsubmit="return confirm('Hapus pengajuan ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-icon btn-label-danger">

                                                        <i class="ti tabler-trash"></i>

                                                    </button>

                                                </form>
                                            @endcan
                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="text-center py-5">

                                    <i class="ti tabler-file-off fs-1 text-muted"></i>

                                    <div class="mt-2 text-muted">
                                        Tidak ada data pengajuan ditemukan.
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

                    {{ $pengajuans->firstItem() ?? 0 }}

                    -

                    {{ $pengajuans->lastItem() ?? 0 }}

                    of

                    {{ $pengajuans->total() }}

                    entries

                </div>

                <div>
                    {{ $pengajuans->onEachSide(1)->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
