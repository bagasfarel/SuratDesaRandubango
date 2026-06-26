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
                        Jenis Pengajuan
                    </h4>

                    <small class="text-muted">
                        Kelola seluruh jenis layanan pengajuan surat desa.
                    </small>

                </div>

                @can('create', App\Models\JenisPengajuan::class)
                    <a href="{{ route('jenis-pengajuans.create') }}" class="btn btn-primary">

                        <i class="ti tabler-plus me-2"></i>
                        Tambah Jenis Pengajuan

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
                Daftar Jenis Pengajuan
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

                        <select name="per_page" class="form-select form-select-sm"
                            onchange="this.form.submit()">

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

                        <input type="hidden" name="per_page"
                            value="{{ request('per_page', 10) }}">

                        <span class="small fw-semibold">
                            Search
                        </span>

                        <input type="search"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control form-control-sm"
                            placeholder="Cari kode atau nama pengajuan...">

                    </form>

                </div>

            </div>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-active">

                        <tr>

                            <th width="60">#</th>
                            <th width="120">Kode</th>
                            <th>Nama Pengajuan</th>
                            <th width="250">Persyaratan</th>
                            <th width="180">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($jenisPengajuans as $i => $jenisPengajuan)

                            <tr>

                                <td class="text-muted">
                                    {{ $jenisPengajuans->firstItem() + $i }}
                                </td>

                                <td>

                                    <span class="badge bg-label-primary">
                                        {{ $jenisPengajuan->kode }}
                                    </span>

                                </td>

                                <td>

                                    <div class="fw-semibold">
                                        {{ $jenisPengajuan->nama_pengajuan }}
                                    </div>

                                </td>

                                <td>

                                    <small class="text-muted">

                                        {{ \Illuminate\Support\Str::limit($jenisPengajuan->persyaratan, 60) }}

                                    </small>

                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        @can('view', $jenisPengajuan)
                                            <a href="{{ route('jenis-pengajuans.show', $jenisPengajuan) }}"
                                                class="btn btn-sm btn-icon btn-label-info">

                                                <i class="ti tabler-eye"></i>

                                            </a>
                                        @endcan

                                        @can('update', $jenisPengajuan)
                                            <a href="{{ route('jenis-pengajuans.edit', $jenisPengajuan) }}"
                                                class="btn btn-sm btn-icon btn-label-warning">

                                                <i class="ti tabler-edit"></i>

                                            </a>
                                        @endcan

                                        @can('delete', $jenisPengajuan)
                                            <form action="{{ route('jenis-pengajuans.destroy', $jenisPengajuan) }}"
                                                method="POST"
                                                onsubmit="return confirm('Delete this jenis pengajuan?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-sm btn-icon btn-label-danger">

                                                    <i class="ti tabler-trash"></i>

                                                </button>

                                            </form>
                                        @endcan

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-5">

                                    <i class="ti tabler-file-off fs-1 text-muted"></i>

                                    <div class="mt-2 text-muted">
                                        Tidak ada jenis pengajuan ditemukan.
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

                    {{ $jenisPengajuans->firstItem() ?? 0 }}

                    -

                    {{ $jenisPengajuans->lastItem() ?? 0 }}

                    of

                    {{ $jenisPengajuans->total() }}

                    records

                </div>

                <div>
                    {{ $jenisPengajuans->onEachSide(1)->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection