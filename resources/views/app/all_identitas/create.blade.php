@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="card mb-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>

                <h4 class="mb-1">
                    <i class="ti tabler-id me-2"></i>
                    Tambah Identitas
                </h4>

                <small class="text-muted">
                    Tambahkan data identitas penduduk baru.
                </small>

            </div>

            <a href="{{ route('all-identitas.index') }}"
                class="btn btn-label-secondary">

                <i class="ti tabler-arrow-left me-2"></i>
                Kembali

            </a>

        </div>

    </div>

</div>

{{-- Form --}}
<div class="card">

    <div class="card-header">

        <h5 class="mb-0">

            <i class="ti tabler-user-plus me-2"></i>
            Form Identitas

        </h5>

    </div>

    <div class="card-body">

        <x-form
            method="POST"
            action="{{ route('all-identitas.store') }}">

            @include('app.all_identitas.form-inputs')

            <div class="d-flex justify-content-end gap-2 mt-4">

                <a href="{{ route('all-identitas.index') }}"
                    class="btn btn-label-secondary">

                    <i class="ti tabler-x me-2"></i>
                    Batal

                </a>

                <button type="submit"
                    class="btn btn-primary">

                    <i class="ti tabler-device-floppy me-2"></i>
                    Simpan Data

                </button>

            </div>

        </x-form>

    </div>

</div>
@endsection
