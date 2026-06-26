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
                        <i class="ti tabler-lock me-2"></i>
                        Permissions Management
                    </h4>

                    <small class="text-muted">
                        Manage system permissions and access controls
                    </small>
                </div>

                @can('create', App\Models\Permission::class)
                    <a href="{{ route('permissions.create') }}" class="btn btn-primary">

                        <i class="ti tabler-plus me-2"></i>
                        Add Permission

                    </a>
                @endcan

            </div>

        </div>

    </div>

    {{-- Table --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                <i class="ti tabler-shield-check me-2"></i>
                Permissions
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
                                <option value="{{ $size }}" {{ request('per_page', 10) == $size ? 'selected' : '' }}>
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

                        <input type="search" name="search" value="{{ request('search') }}"
                            placeholder="Search permission..." class="form-control form-control-sm">

                    </form>

                </div>

            </div>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-active">

                        <tr>
                            <th width="70">#</th>
                            <th>Permission</th>
                            <th>Action Type</th>
                            <th width="180">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($permissions as $i => $permission)
                            @php

                                $action = explode(' ', $permission->name)[0] ?? '';

                                $badgeClass = match ($action) {
                                    'view-any' => 'bg-label-info',
                                    'view' => 'bg-label-primary',
                                    'create' => 'bg-label-success',
                                    'update' => 'bg-label-warning',
                                    'delete' => 'bg-label-danger',
                                    default => 'bg-label-secondary',
                                };

                            @endphp

                            <tr>

                                <td class="text-muted">
                                    {{ $permissions->firstItem() + $i }}
                                </td>

                                <td>
                                    <code class="text-dark">
                                        {{ $permission->name }}
                                    </code>
                                </td>

                                <td>

                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucfirst($action) }}
                                    </span>

                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        @can('view', $permission)
                                            <a href="{{ route('permissions.show', $permission) }}"
                                                class="btn btn-sm btn-icon btn-label-info">

                                                <i class="ti tabler-eye"></i>

                                            </a>
                                        @endcan

                                        @can('update', $permission)
                                            <a href="{{ route('permissions.edit', $permission) }}"
                                                class="btn btn-sm btn-icon btn-label-warning">

                                                <i class="ti tabler-edit"></i>

                                            </a>
                                        @endcan

                                        @can('delete', $permission)
                                            <form action="{{ route('permissions.destroy', $permission) }}" method="POST"
                                                onsubmit="return confirm('Delete this permission?')">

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
                                <td colspan="4" class="text-center text-muted">
                                    No permissions found.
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

                    {{ $permissions->firstItem() ?? 0 }}

                    -

                    {{ $permissions->lastItem() ?? 0 }}

                    of

                    {{ $permissions->total() }}

                    permissions

                </div>

                <div class="dataTables_paginate paginate_button">
                    {{ $permissions->onEachSide(1)->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
