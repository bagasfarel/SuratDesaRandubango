@extends('layouts.app')

@section('content')
    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4">

            <i class="ti tabler-alert-circle me-2"></i>

            <strong>Terdapat kesalahan:</strong>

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

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>

                    <h4 class="mb-1">
                        <i class="ti tabler-edit me-2"></i>
                        Edit Jenis Pengajuan
                    </h4>

                    <small class="text-muted">
                        Perbarui informasi jenis pengajuan yang tersedia di sistem.
                    </small>

                </div>

            </div>

        </div>

    </div>

    {{-- Form --}}
    <div class="card">

        <div class="card-body">

            <x-form method="PUT" action="{{ route('jenis-pengajuans.update', $jenisPengajuan) }}">

                @include('app.jenis_pengajuans.form-inputs')

                <hr class="my-4">

                <div class="d-flex justify-content-between">

                    <div class="d-flex gap-2">

                        <a href="{{ route('jenis-pengajuans.index') }}" class="btn btn-label-secondary">

                            <i class="ti tabler-arrow-left me-1"></i>
                            Back

                        </a>

                        <a href="{{ route('jenis-pengajuans.create') }}" class="btn btn-label-primary">

                            <i class="ti tabler-plus me-1"></i>
                            New

                        </a>

                    </div>

                    <button type="submit" class="btn btn-primary">

                        <i class="ti tabler-device-floppy me-1"></i>
                        Update Jenis Pengajuan

                    </button>

                </div>

            </x-form>

        </div>

    </div>
@endsection
