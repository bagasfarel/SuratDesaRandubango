@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h4 class="card-title mb-1">
                                <i class="ti tabler-edit me-2"></i>
                                @lang('crud.users.edit_title')
                            </h4>
                            <small class="text-muted">
                                Perbarui informasi pengguna yang sudah terdaftar.
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('users.index') }}" class="btn btn-label-secondary">
                                <i class="ti tabler-arrow-left me-1"></i>
                                @lang('crud.common.back')
                            </a>
                            <a href="{{ route('users.create') }}" class="btn btn-label-primary">
                                <i class="ti tabler-plus me-1"></i>
                                @lang('crud.common.create')
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <x-form method="PUT" action="{{ route('users.update', $user) }}">
                        @include('app.users.form-inputs')
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('users.index') }}" class="btn btn-label-secondary">
                                <i class="ti tabler-arrow-left me-1"></i>
                                @lang('crud.common.back')
                            </a>
                            <a href="{{ route('users.create') }}" class="btn btn-label-primary">
                                <i class="ti tabler-plus me-1"></i>
                                @lang('crud.common.create')
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti tabler-device-floppy me-1"></i>
                                @lang('crud.common.update')
                            </button>
                        </div>
                    </x-form>
                </div>
            </div>
        </div>
    </div>
@endsection
