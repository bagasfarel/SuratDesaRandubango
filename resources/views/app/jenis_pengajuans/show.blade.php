@extends('layouts.app')

@section('content')
    {{-- Header --}}
    <div class="card mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>

                    <div class="d-flex align-items-center">

                        <div class="avatar avatar-lg me-3">

                            <span class="avatar-initial rounded bg-label-primary">

                                <i class="ti tabler-file-description fs-3"></i>

                            </span>

                        </div>

                        <div>

                            <h4 class="mb-1">
                                {{ $jenisPengajuan->nama_pengajuan }}
                            </h4>

                            <span class="badge bg-label-primary">

                                {{ $jenisPengajuan->kode }}

                            </span>

                        </div>

                    </div>

                </div>

                <div class="d-flex gap-2">

                    @can('update', $jenisPengajuan)
                        <a href="{{ route('jenis-pengajuans.edit', $jenisPengajuan) }}" class="btn btn-primary">

                            <i class="ti tabler-edit me-1"></i>
                            Edit

                        </a>
                    @endcan

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        {{-- Information --}}
        <div class="col-lg-4">

            <div class="card h-100">

                <div class="card-header">

                    <h5 class="mb-0">

                        <i class="ti tabler-info-circle me-2"></i>
                        Informasi

                    </h5>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <small class="text-muted d-block">
                            Kode Pengajuan
                        </small>

                        <span class="badge bg-label-primary fs-6">

                            {{ $jenisPengajuan->kode }}

                        </span>

                    </div>

                    <div>

                        <small class="text-muted d-block">
                            Nama Pengajuan
                        </small>

                        <div class="fw-semibold">

                            {{ $jenisPengajuan->nama_pengajuan }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Persyaratan --}}
        <div class="col-lg-8">

            <div class="card">

                <div class="card-header">

                    <h5 class="mb-0">

                        <i class="ti tabler-checklist me-2"></i>
                        Persyaratan Pengajuan

                    </h5>

                </div>

                <div class="card-body">

                    @php
                        $persyaratan = preg_split('/\r\n|\r|\n/', $jenisPengajuan->persyaratan);
                    @endphp

                    @if (!empty($jenisPengajuan->persyaratan))
                        <div class="list-group list-group-flush">

                            @foreach ($persyaratan as $item)
                                @if (trim($item))
                                    <div class="list-group-item px-0">

                                        <i class="ti tabler-circle-check text-success me-2"></i>

                                        {{ trim($item) }}

                                    </div>
                                @endif
                            @endforeach

                        </div>
                    @else
                        <div class="text-center py-4">

                            <i class="ti tabler-file-off fs-1 text-muted"></i>

                            <p class="text-muted mt-2 mb-0">

                                Belum ada persyaratan yang ditentukan.

                            </p>

                        </div>
                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- Footer Actions --}}
    <div class="card mt-4">

        <div class="card-body">

            <div class="d-flex justify-content-between">

                <a href="{{ route('jenis-pengajuans.index') }}" class="btn btn-label-secondary">

                    <i class="ti tabler-arrow-left me-1"></i>
                    Back

                </a>

                @can('create', App\Models\JenisPengajuan::class)
                    <a href="{{ route('jenis-pengajuans.create') }}" class="btn btn-primary">

                        <i class="ti tabler-plus me-1"></i>
                        New Jenis Pengajuan

                    </a>
                @endcan

            </div>

        </div>

    </div>
@endsection
