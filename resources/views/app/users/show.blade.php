@extends('layouts.app')

@section('content')
    {{-- Hero Profile --}}
    <div class="card mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center">

                    <div class="avatar avatar-xl me-3">

                        <span class="avatar-initial rounded-circle bg-label-primary fs-3">

                            {{ strtoupper(substr($user->name, 0, 1)) }}

                        </span>

                    </div>

                    <div>

                        <h3 class="mb-1">
                            {{ $user->name }}
                        </h3>

                        <div class="text-muted mb-2">
                            NIK: {{ $user->nik }}
                        </div>

                        @php
                            $roleClass = match ($user->role) {
                                'admin' => 'bg-label-danger',
                                'kepdes' => 'bg-label-warning',
                                default => 'bg-label-primary',
                            };

                            $statusClass = $user->status == 'registered' ? 'bg-label-success' : 'bg-label-warning';
                        @endphp

                        <span class="badge {{ $roleClass }} me-1">
                            {{ ucfirst($user->role) }}
                        </span>

                        <span class="badge {{ $statusClass }}">
                            {{ ucfirst($user->status) }}
                        </span>

                    </div>

                </div>

                <div class="d-flex gap-2">

                    <a href="{{ route('users.index') }}" class="btn btn-label-secondary">

                        <i class="ti tabler-arrow-left me-2"></i>
                        Back

                    </a>

                    @can('update', $user)
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">

                            <i class="ti tabler-edit me-2"></i>
                            Edit User

                        </a>
                    @endcan

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        {{-- Main Content --}}
        <div class="col-lg-8">

            {{-- Personal Information --}}
            <div class="card mb-4">

                <div class="card-header">

                    <h5 class="mb-0">

                        <i class="ti tabler-user me-2"></i>
                        Informasi Pengguna

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <div class="border rounded p-3 h-100">

                                <small class="text-muted d-block mb-1">
                                    Nama Lengkap
                                </small>

                                <div class="fw-semibold fs-6">
                                    {{ $user->name }}
                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="border rounded p-3 h-100">

                                <small class="text-muted d-block mb-1">
                                    NIK
                                </small>

                                <div class="fw-semibold fs-6">
                                    {{ $user->nik }}
                                </div>

                            </div>

                        </div>

                        <div class="col-12">

                            <div class="border rounded p-3">

                                <small class="text-muted d-block mb-1">
                                    Email
                                </small>

                                <div class="fw-semibold">
                                    {{ $user->email ?: '-' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Permission Roles --}}
            <div class="card">

                <div class="card-header">

                    <h5 class="mb-0">

                        <i class="ti tabler-shield-lock me-2"></i>
                        Hak Akses Sistem

                    </h5>

                </div>

                <div class="card-body">

                    @forelse($user->roles as $role)
                        <span class="badge bg-label-primary me-1 mb-2 p-2">

                            <i class="ti tabler-shield-check me-1"></i>
                            {{ ucfirst($role->name) }}

                        </span>

                    @empty

                        <div class="text-muted">

                            Belum memiliki role tambahan.

                        </div>
                    @endforelse

                </div>

            </div>

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">

            {{-- Account Summary --}}
            <div class="card mb-4">

                <div class="card-header">

                    <h6 class="mb-0">

                        <i class="ti tabler-chart-pie me-2"></i>
                        Ringkasan Akun

                    </h6>

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span>User ID</span>

                        <span class="fw-bold">
                            #{{ $user->id }}
                        </span>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span>Status Akun</span>

                        <span class="badge {{ $statusClass }}">
                            {{ ucfirst($user->status) }}
                        </span>

                    </div>

                    <div class="d-flex justify-content-between align-items-center">

                        <span>Role Utama</span>

                        <span class="badge {{ $roleClass }}">
                            {{ ucfirst($user->role) }}
                        </span>

                    </div>

                </div>

            </div>

            {{-- Activity Timeline --}}
            <div class="card">

                <div class="card-header">

                    <h6 class="mb-0">

                        <i class="ti tabler-clock me-2"></i>
                        Riwayat Data

                    </h6>

                </div>

                <div class="card-body">

                    <ul class="timeline mb-0">

                        <li class="timeline-item timeline-item-transparent">

                            <span class="timeline-point timeline-point-success"></span>

                            <div class="timeline-event">

                                <div class="timeline-header mb-1">

                                    <h6 class="mb-0">
                                        Dibuat
                                    </h6>

                                </div>

                                <small>
                                    {{ $user->created_at?->format('d M Y H:i') }}
                                </small>

                            </div>

                        </li>

                        <li class="timeline-item timeline-item-transparent">

                            <span class="timeline-point timeline-point-primary"></span>

                            <div class="timeline-event">

                                <div class="timeline-header mb-1">

                                    <h6 class="mb-0">
                                        Terakhir Diubah
                                    </h6>

                                </div>

                                <small>
                                    {{ $user->updated_at?->format('d M Y H:i') }}
                                </small>

                            </div>

                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>
@endsection
