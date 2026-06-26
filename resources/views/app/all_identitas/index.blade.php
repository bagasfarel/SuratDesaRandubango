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
                        <i class="ti tabler-id me-2"></i>
                        Data Identitas
                    </h4>

                    <small class="text-muted">
                        Kelola data identitas penduduk SIPADES
                    </small>

                </div>

                @can('create', App\Models\Identitas::class)
                    <a href="{{ route('all-identitas.create') }}" class="btn btn-primary">

                        <i class="ti tabler-plus me-2"></i>
                        Tambah Identitas

                    </a>
                @endcan

            </div>

        </div>

    </div>

    {{-- Table --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                <i class="ti tabler-users me-2"></i>
                Daftar Identitas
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
                                <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>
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
                            class="form-control form-control-sm" placeholder="Cari nama atau NIK...">

                    </form>

                </div>

            </div>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-active">

                        <tr>
                            <th width="70">#</th>
                            <th>Penduduk</th>
                            <th>NIK</th>
                            <th>Gender</th>
                            <th>Pekerjaan</th>
                            <th>Tanggal Lahir</th>
                            <th width="180">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($allIdentitas as $i => $identitas)
                            @php
                                $genderClass = $identitas->gender == 'male' ? 'bg-label-primary' : 'bg-label-danger';
                            @endphp

                            <tr>

                                <td class="text-muted">
                                    {{ $allIdentitas->firstItem() + $i }}
                                </td>

                                {{-- User + Nama --}}
                                <td>

                                    <div class="d-flex align-items-center">

                                        <div class="avatar avatar-sm me-3">

                                            <span class="avatar-initial rounded-circle bg-label-primary">

                                                {{ strtoupper(substr($identitas->nama ?? 'U', 0, 1)) }}

                                            </span>

                                        </div>

                                        <div>

                                            <div class="fw-semibold">
                                                {{ $identitas->nama }}
                                            </div>

                                            <small class="text-muted">
                                                {{ optional($identitas->user)->name ?? 'No User' }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    <span class="fw-medium">
                                        {{ $identitas->nik }}
                                    </span>
                                </td>

                                <td>

                                    <span class="badge {{ $genderClass }}">

                                        {{ $identitas->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}

                                    </span>

                                </td>

                                <td>
                                    {{ $identitas->pekerjaan ?? '-' }}
                                </td>

                                <td>
                                    {{ $identitas->tanggal_lahir ? \Carbon\Carbon::parse($identitas->tanggal_lahir)->format('d M Y') : '-' }}
                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex gap-1">

                                        @can('view', $identitas)
                                            <a href="{{ route('all-identitas.show', $identitas) }}"
                                                class="btn btn-sm btn-icon btn-label-info">

                                                <i class="ti tabler-eye"></i>

                                            </a>
                                        @endcan

                                        @can('update', $identitas)
                                            <a href="{{ route('all-identitas.edit', $identitas) }}"
                                                class="btn btn-sm btn-icon btn-label-warning">

                                                <i class="ti tabler-edit"></i>

                                            </a>
                                        @endcan

                                        @can('delete', $identitas)
                                            <form action="{{ route('all-identitas.destroy', $identitas) }}" method="POST"
                                                onsubmit="return confirm('Delete this data?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-icon btn-label-danger">

                                                    <i class="ti tabler-trash"></i>

                                                </button>

                                            </form>
                                        @endcan

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-5">

                                    <i class="ti tabler-id fs-1 text-muted"></i>

                                    <div class="mt-2 text-muted">

                                        Tidak ada data identitas ditemukan.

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

                    {{ $allIdentitas->firstItem() ?? 0 }}

                    -

                    {{ $allIdentitas->lastItem() ?? 0 }}

                    of

                    {{ $allIdentitas->total() }}

                    identitas

                </div>

                <div class="dataTables_paginate paginate_button">
                    {{ $allIdentitas->onEachSide(1)->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
