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

    {{-- Header --}}
    <div class="card mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    <h4 class="mb-1">
                        <i class="ti tabler-shield-lock me-2"></i>
                        Roles Management
                    </h4>

                    <small class="text-muted">
                        Manage system roles and permission assignments
                    </small>
                </div>

                @can('create', App\Models\Role::class)
                    <a href="{{ route('roles.create') }}" class="btn btn-primary">

                        <i class="ti tabler-plus me-2"></i>
                        Add Role

                    </a>
                @endcan

            </div>

        </div>

    </div>

    {{-- Table --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                <i class="ti tabler-lock-access me-2"></i>
                Roles
            </h5>

        </div>

        <div class="card-body">

            {{-- Search & Entries --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <div>

                    <form method="GET" class="d-flex align-items-center gap-2">

                        <label class="small fw-semibold mb-0">
                            Show
                        </label>

                        <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">

                            @foreach ([10, 25, 50] as $size)
                                <option value="{{ $size }}"
                                    {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach

                        </select>

                        <span class="small">entries</span>

                        <input type="hidden" name="search" value="{{ request('search') }}">

                    </form>

                </div>

                <div>

                    <form method="GET" class="d-flex align-items-center gap-2">

                        <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">

                        <span class="small fw-semibold">
                            Search
                        </span>

                        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search role..."
                            class="form-control form-control-sm">

                    </form>

                </div>

            </div>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-active">

                        <tr>
                            <th width="70">#</th>
                            <th>Role</th>
                            <th>Permissions</th>
                            <th width="180">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($roles as $i => $role)
                            @php

                                $roleClass = match ($role->name) {
                                    'super-admin' => 'bg-label-danger',
                                    'admin' => 'bg-label-primary',
                                    'kepdes' => 'bg-label-warning',
                                    'warga' => 'bg-label-info',
                                    default => 'bg-label-secondary',
                                };

                            @endphp

                            <tr>

                                <td class="text-muted">
                                    {{ $roles->firstItem() + $i }}
                                </td>

                                {{-- Role --}}
                                <td>

                                    <div class="d-flex align-items-center">

                                        <div class="avatar avatar-sm me-3">

                                            <span class="avatar-initial rounded-circle {{ $roleClass }}">
                                                {{ strtoupper(substr($role->name, 0, 1)) }}
                                            </span>

                                        </div>

                                        <div>

                                            <div class="fw-semibold">
                                                {{ ucfirst($role->name) }}
                                            </div>

                                            <small class="text-muted">
                                                Role ID #{{ $role->id }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                {{-- Permissions --}}
                                <td>

                                    <span class="badge bg-label-success">

                                        {{ $role->permissions->count() }}

                                        Permission(s)

                                    </span>

                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex gap-1">

                                        @can('view', $role)
                                            <a href="{{ route('roles.show', $role) }}"
                                                class="btn btn-sm btn-icon btn-label-info">

                                                <i class="ti tabler-eye"></i>

                                            </a>
                                        @endcan

                                        @can('update', $role)
                                            <a href="{{ route('roles.edit', $role) }}"
                                                class="btn btn-sm btn-icon btn-label-warning">

                                                <i class="ti tabler-edit"></i>

                                            </a>
                                        @endcan

                                        @can('delete', $role)
                                            <form action="{{ route('roles.destroy', $role) }}" method="POST"
                                                onsubmit="return confirm('Delete this role?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-icon btn-label-danger">

                                                    <i class="ti tabler-trash"></i>

                                                </button>

                                            </form>
                                        @endcan

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="text-center py-5">

                                    <i class="ti tabler-shield-lock fs-1 text-muted"></i>

                                    <div class="mt-2 text-muted">
                                        No roles found.
                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Footer --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <div>

                    Showing

                    {{ $roles->firstItem() ?? 0 }}

                    -

                    {{ $roles->lastItem() ?? 0 }}

                    of

                    {{ $roles->total() }}

                    roles

                </div>

                <div class="dataTables_paginate paginate_button">
                    {{ $roles->onEachSide(1)->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
