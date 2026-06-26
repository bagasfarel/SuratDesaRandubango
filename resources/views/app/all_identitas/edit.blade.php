@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="card mb-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>

                <h4 class="mb-1">
                    <i class="ti tabler-edit me-2"></i>
                    Edit Identitas
                </h4>

                <small class="text-muted">
                    Perbarui data identitas penduduk.
                </small>

            </div>

            <div class="d-flex gap-2">

                <a href="{{ route('all-identitas.index') }}"
                    class="btn btn-label-secondary">

                    <i class="ti tabler-arrow-left me-2"></i>
                    Kembali

                </a>

                @can('view', $identitas)
                    <a href="{{ route('all-identitas.show', $identitas) }}"
                        class="btn btn-label-info">

                        <i class="ti tabler-eye me-2"></i>
                        Detail

                    </a>
                @endcan

            </div>

        </div>

    </div>

</div>

{{-- Form --}}
<div class="card">

    <div class="card-header">

        <h5 class="mb-0">

            <i class="ti tabler-id-badge-2 me-2"></i>
            Form Edit Identitas

        </h5>

    </div>

    <div class="card-body">

        <x-form
            method="PUT"
            action="{{ route('all-identitas.update', $identitas) }}">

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
                    Update Data

                </button>

            </div>

        </x-form>

    </div>

</div>
@endsection
