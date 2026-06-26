@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h4 class="card-title mb-1">
                                <i class="ti tabler-user-plus me-2"></i>
                                @lang('crud.users.create_title')
                            </h4>
                            <small class="text-muted">
                                Tambahkan data pengguna baru ke dalam sistem.
                            </small>
                        </div>
                        <a href="{{ route('users.index') }}" class="btn btn-label-secondary">
                            <i class="ti tabler-arrow-left me-1"></i>
                            @lang('crud.common.back')
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <x-form method="POST" action="{{ route('users.store') }}">
                        @include('app.users.form-inputs')
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('users.index') }}" class="btn btn-label-secondary">
                                <i class="ti tabler-arrow-left me-1"></i>
                                @lang('crud.common.back')
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti tabler-device-floppy me-1"></i>
                                @lang('crud.common.create')
                            </button>
                        </div>
                    </x-form>
                </div>
            </div>
        </div>
    </div>
@endsection
