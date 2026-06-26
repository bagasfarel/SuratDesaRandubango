@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">

        <div class="col-lg-8">

            {{-- Digital ID Card --}}
            <div class="card border-0 shadow">

                <div class="card-body p-0">

                    {{-- Header --}}
                    <div class="bg-label-info p-4 rounded-top">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <small class="">
                                    SISTEM INFORMASI PELAYANAN ADMINISTRASI DESA
                                </small>

                                <h3 class="mb-0 mt-1">
                                    KARTU IDENTITAS DIGITAL
                                </h3>

                            </div>

                            <i class="ti tabler-id fs-1"></i>

                        </div>

                    </div>

                    {{-- Body --}}
                    <div class="p-4">

                        <div class="row">

                            {{-- Avatar --}}
                            <div class="col-md-3 text-left">

                                <div class="avatar avatar-xl mx-auto mb-10">

                                    <span class="avatar-initial rounded-circle bg-label-primary"
                                        style="width:100px;height:100px;font-size:36px;">

                                        {{ strtoupper(substr($identitas->nama, 0, 1)) }}

                                    </span>

                                </div>

                            </div>

                            {{-- Identity --}}
                            <div class="col-md-9">

                                <h3 class="mb-1">
                                    {{ $identitas->nama }}
                                </h3>

                                <p class="text-muted mb-3">
                                    Penduduk Desa
                                </p>

                                <div class="alert alert-primary mb-3">

                                    <strong>NIK:</strong>
                                    {{ $identitas->nik }}

                                </div>

                                <div class="d-flex flex-wrap gap-2">

                                    <span class="badge bg-label-success">

                                        {{ strtoupper($identitas->kewarganegaraan) }}

                                    </span>

                                    <span class="badge bg-label-info">

                                        {{ ucfirst($identitas->status) }}

                                    </span>

                                </div>

                            </div>

                        </div>

                        <hr>

                        {{-- Data --}}
                        <div class="row g-4">

                            <div class="col-md-6">
                                <small class="text-muted">Jenis Kelamin</small>
                                <div class="fw-semibold">
                                    {{ ucfirst($identitas->gender) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Agama</small>
                                <div class="fw-semibold">
                                    {{ $identitas->agama }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Tempat Lahir</small>
                                <div class="fw-semibold">
                                    {{ $identitas->tempat_lahir }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Tanggal Lahir</small>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($identitas->tanggal_lahir)->format('d F Y') }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Pekerjaan</small>
                                <div class="fw-semibold">
                                    {{ $identitas->pekerjaan }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Status</small>
                                <div class="fw-semibold">
                                    {{ ucfirst($identitas->status) }}
                                </div>
                            </div>

                            <div class="col-12">

                                <small class="text-muted">
                                    Alamat
                                </small>

                                <div class="fw-semibold">
                                    {{ $identitas->alamat }}
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="bg-lighter px-4 py-3 rounded-bottom">

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">

                                <i class="ti tabler-arrow-left me-1"></i>
                                Kembali

                            </a>

                            <a href="{{ route('warga-identitas.edit') }}" class="btn btn-primary">

                                <i class="ti tabler-edit me-1"></i>
                                Edit Identitas

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
