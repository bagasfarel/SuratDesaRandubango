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
                        <i class="ti tabler-users me-2"></i>
                        User Management
                    </h4>

                    <small class="text-muted">
                        Kelola data pengguna SIPADES.
                    </small>

                </div>

                @can('create', App\Models\User::class)
                    <a href="{{ route('users.create') }}" class="btn btn-primary">

                        <i class="ti tabler-plus me-2"></i>
                        Tambah User

                    </a>
                @endcan

            </div>

        </div>

    </div>

    {{-- Table --}}
    <div class="card">

        <div class="card-header">

            <h5 class="mb-0">
                <i class="ti tabler-user-circle me-2"></i>
                Daftar Pengguna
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

                        <input type="search" name="search" value="{{ request('search') }}"
                            class="form-control form-control-sm" placeholder="Cari nama, NIK, email...">

                    </form>

                </div>

            </div>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-active">

                        <tr>

                            <th width="60">#</th>
                            <th>User</th>
                            <th>NIK</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th width="180">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $i => $user)
                            @php

                                $roleClass = match ($user->role) {
                                    'admin' => 'bg-label-danger',
                                    'kepdes' => 'bg-label-warning',
                                    'warga' => 'bg-label-primary',
                                    default => 'bg-label-secondary',
                                };

                                $statusClass = match ($user->status) {
                                    'registered' => 'bg-label-success',
                                    'requested' => 'bg-label-warning',
                                    default => 'bg-label-secondary',
                                };

                            @endphp

                            <tr>

                                <td class="text-muted">
                                    {{ $users->firstItem() + $i }}
                                </td>

                                {{-- User --}}
                                <td>

                                    <div class="d-flex align-items-center">

                                        <div class="avatar avatar-sm me-3">

                                            <span class="avatar-initial rounded-circle bg-label-primary">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>

                                        </div>

                                        <div>

                                            <div class="fw-semibold">
                                                {{ $user->name }}
                                            </div>

                                            <small class="text-muted">
                                                ID #{{ $user->id }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                {{-- NIK --}}
                                <td>
                                    {{ $user->nik ?? '-' }}
                                </td>

                                {{-- Email --}}
                                <td>
                                    {{ $user->email ?: '-' }}
                                </td>

                                {{-- Role --}}
                                <td>

                                    <span class="badge {{ $roleClass }}">
                                        {{ ucfirst($user->role) }}
                                    </span>

                                </td>

                                {{-- Status --}}
                                <td>

                                    <span class="badge {{ $statusClass }}">
                                        {{ ucfirst($user->status) }}
                                    </span>

                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex gap-1">

                                        @can('view', $user)
                                            <a href="{{ route('users.show', $user) }}"
                                                class="btn btn-sm btn-icon btn-label-info">

                                                <i class="ti tabler-eye"></i>

                                            </a>
                                        @endcan

                                        @can('update', $user)
                                            <a href="{{ route('users.edit', $user) }}"
                                                class="btn btn-sm btn-icon btn-label-warning">

                                                <i class="ti tabler-edit"></i>

                                            </a>
                                        @endcan

                                        @can('delete', $user)
                                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                onsubmit="return confirm('Delete this user?')">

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

                                <td colspan="7" class="text-center py-5">

                                    <i class="ti tabler-users fs-1 text-muted"></i>

                                    <div class="mt-2 text-muted">
                                        Tidak ada data pengguna ditemukan.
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

                    {{ $users->firstItem() ?? 0 }}

                    -

                    {{ $users->lastItem() ?? 0 }}

                    of

                    {{ $users->total() }}

                    users

                </div>

                <div>
                    {{ $users->onEachSide(1)->links() }}
                </div>

            </div>

        </div>

    </div>
@endsection
