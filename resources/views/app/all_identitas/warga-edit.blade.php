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

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">

            <i class="ti tabler-alert-circle me-2"></i>

            <strong>Terdapat kesalahan pada form.</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>
    @endif

    {{-- Header --}}
    <div class="card mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>

                    <h4 class="mb-1">

                        <i class="ti tabler-edit me-2"></i>

                        Edit Data Identitas

                    </h4>

                    <small class="text-muted">

                        Perbarui informasi identitas Anda apabila terdapat perubahan data.

                    </small>

                </div>

                <a href="{{ route('warga-identitas') }}" class="btn btn-label-secondary">

                    <i class="ti tabler-arrow-left me-2"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

    {{-- Form --}}
    <div class="card">

        <div class="card-body">

            <div class="alert alert-warning">

                <i class="ti tabler-alert-triangle me-2"></i>

                Perubahan data identitas dapat mempengaruhi informasi pada surat yang akan diajukan.

            </div>

            <x-form method="PUT" action="{{ route('warga-identitas.update') }}">

                @include('app.all_identitas.warga-form-inputs')

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('warga-identitas') }}" class="btn btn-label-secondary">

                        <i class="ti tabler-x me-2"></i>
                        Batal

                    </a>

                    <button type="submit" class="btn btn-primary">

                        <i class="ti tabler-device-floppy me-2"></i>
                        Update Identitas

                    </button>

                </div>

            </x-form>

        </div>

    </div>

@endsection
