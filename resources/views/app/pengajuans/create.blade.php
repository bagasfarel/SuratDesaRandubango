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
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4">

            <i class="ti tabler-alert-circle me-2"></i>

            <strong>Terjadi Kesalahan!</strong>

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

            <div class="d-flex align-items-center">

                <a href="{{ route('pengajuans.index') }}" class="btn btn-icon btn-label-secondary me-3">

                    <i class="ti tabler-arrow-left"></i>

                </a>

                <div>

                    <h4 class="mb-1">
                        <i class="ti tabler-file-plus me-2"></i>
                        Buat Pengajuan Baru
                    </h4>

                    <small class="text-muted">
                        Lengkapi data pengajuan surat sesuai kebutuhan.
                    </small>

                </div>

            </div>

        </div>

    </div>

    {{-- Form --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                <i class="ti tabler-file-description me-2"></i>
                Form Pengajuan
            </h5>

        </div>

        <div class="card-body">

            <x-form method="POST" action="{{ route('pengajuans.store') }}" has-files>

                @include('app.pengajuans.form-inputs')

                <hr class="my-4">

                <div class="d-flex justify-content-between">

                    <a href="{{ route('pengajuans.index') }}" class="btn btn-label-secondary">

                        <i class="ti tabler-arrow-left me-1"></i>
                        Kembali

                    </a>

                    <button type="submit" class="btn btn-primary">

                        <i class="ti tabler-device-floppy me-1"></i>
                        Simpan Pengajuan

                    </button>

                </div>

            </x-form>

        </div>

    </div>
@endsection
{{-- @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            Dropzone.autoDiscover = false;

            const el = document.querySelector('#dropzone-basic');

            if (!el) return;

            const dz = new Dropzone(el, {

                url: "#",

                autoProcessQueue: false,

                previewTemplate: `
            <div class="dz-preview dz-file-preview">
                <div class="dz-details">
                    <div class="dz-thumbnail">
                        <img data-dz-thumbnail>
                    </div>
                    <div class="dz-filename" data-dz-name></div>
                    <div class="dz-size" data-dz-size></div>
                </div>
            </div>
        `,

                maxFiles: 1,

                acceptedFiles: "image/jpeg,image/png,image/jpg",

                addRemoveLinks: true

            });

            dz.on('addedfile', function(file) {

                const dt = new DataTransfer();

                dt.items.add(file);

                document.getElementById('hiddenDataInput').files = dt.files;

            });

            dz.on('removedfile', function() {

                document.getElementById('hiddenDataInput').value = '';

            });

        });
    </script>
@endpush --}}
