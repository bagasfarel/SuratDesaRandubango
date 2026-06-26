@extends('layouts.app')

@section('content')
    {{-- Profile Header --}}
    <div class="card mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center">

                    <div class="avatar avatar-xl me-3">

                        <span class="avatar-initial rounded-circle bg-label-primary">

                            {{ strtoupper(substr($identitas->nama, 0, 1)) }}

                        </span>

                    </div>

                    <div>

                        <h4 class="mb-1">
                            {{ $identitas->nama }}
                        </h4>

                        <div class="text-muted">
                            NIK : {{ $identitas->nik }}
                        </div>

                    </div>

                </div>

                <div class="d-flex gap-2">

                    <a href="{{ route('all-identitas.index') }}" class="btn btn-label-secondary">

                        <i class="ti tabler-arrow-left me-2"></i>
                        Kembali

                    </a>

                    @can('update', $identitas)
                        <a href="{{ route('all-identitas.edit', $identitas) }}" class="btn btn-primary">

                            <i class="ti tabler-edit me-2"></i>
                            Edit Data

                        </a>
                    @endcan

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        {{-- Main Content --}}
        <div class="col-lg-8">

            {{-- Biodata --}}
            <div class="card mb-4">

                <div class="card-header">

                    <h5 class="mb-0">
                        <i class="ti tabler-id me-2"></i>
                        Biodata Penduduk
                    </h5>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-4">

                            <label class="text-muted small">
                                Nama Lengkap
                            </label>

                            <div class="fw-semibold">
                                {{ $identitas->nama }}
                            </div>

                        </div>

                        <div class="col-md-6 mb-4">

                            <label class="text-muted small">
                                NIK
                            </label>

                            <div class="fw-semibold">
                                {{ $identitas->nik }}
                            </div>

                        </div>

                        <div class="col-md-6 mb-4">

                            <label class="text-muted small">
                                Jenis Kelamin
                            </label>

                            <div>
                                <span class="badge bg-label-info">

                                    {{ $identitas->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}

                                </span>
                            </div>

                        </div>

                        <div class="col-md-6 mb-4">

                            <label class="text-muted small">
                                Agama
                            </label>

                            <div>
                                {{ $identitas->agama }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <label class="text-muted small">
                                Tempat Lahir
                            </label>

                            <div>
                                {{ $identitas->tempat_lahir }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <label class="text-muted small">
                                Tanggal Lahir
                            </label>

                            <div>
                                {{ optional($identitas->tanggal_lahir)->format('d F Y') }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Informasi Kependudukan --}}
            <div class="card mb-4">

                <div class="card-header">

                    <h5 class="mb-0">
                        <i class="ti tabler-building-community me-2"></i>
                        Informasi Kependudukan
                    </h5>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4 mb-4">

                            <label class="text-muted small">
                                Kewarganegaraan
                            </label>

                            <div>

                                <span class="badge bg-label-success">
                                    {{ $identitas->kewarganegaraan }}
                                </span>

                            </div>

                        </div>

                        <div class="col-md-4 mb-4">

                            <label class="text-muted small">
                                Status Perkawinan
                            </label>

                            <div>

                                @php

                                    $statusClass =
                                        $identitas->status == 'kawin' ? 'bg-label-success' : 'bg-label-warning';

                                @endphp

                                <span class="badge {{ $statusClass }}">

                                    {{ ucfirst($identitas->status) }}

                                </span>

                            </div>

                        </div>

                        <div class="col-md-4 mb-4">

                            <label class="text-muted small">
                                Pekerjaan
                            </label>

                            <div>
                                {{ $identitas->pekerjaan }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Alamat --}}
            <div class="card">

                <div class="card-header">

                    <h5 class="mb-0">
                        <i class="ti tabler-map-pin me-2"></i>
                        Alamat Domisili
                    </h5>

                </div>

                <div class="card-body">

                    <p class="mb-0">
                        {{ $identitas->alamat }}
                    </p>

                </div>

            </div>

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">

            {{-- User Account --}}
            <div class="card mb-4">

                <div class="card-header">

                    <h6 class="mb-0">
                        <i class="ti tabler-user-circle me-2"></i>
                        Akun Pengguna
                    </h6>

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">

                        <span>User</span>

                        <strong>
                            {{ optional($identitas->user)->name ?? '-' }}
                        </strong>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span>User ID</span>

                        <strong>
                            #{{ $identitas->user_id }}
                        </strong>

                    </div>

                </div>

            </div>

            {{-- Metadata --}}
            <div class="card">

                <div class="card-header">

                    <h6 class="mb-0">
                        <i class="ti tabler-calendar-event me-2"></i>
                        Metadata
                    </h6>

                </div>

                <div class="card-body">

                    <div class="mb-3">

                        <small class="text-muted">
                            Created At
                        </small>

                        <div>
                            {{ $identitas->created_at?->format('d M Y H:i') }}
                        </div>

                    </div>

                    <div>

                        <small class="text-muted">
                            Last Updated
                        </small>

                        <div>
                            {{ $identitas->updated_at?->format('d M Y H:i') }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
