@php $editing = isset($user) @endphp

<div class="row">
    {{-- User Information --}}
    <div class="col-12 mt-4">
        <h6 class="text-uppercase text-muted fw-semibold">
            Informasi Pengguna
        </h6>
    </div>

    {{-- Name --}}
    <x-inputs.group class="col-md-7 mb-3">

        <label class="form-label fw-semibold">
            <i class="ti tabler-user me-1"></i>
            Nama Lengkap
        </label>

        <x-inputs.text name="name" :value="old('name', $editing ? $user->name : '')" maxlength="255" placeholder="Masukkan nama lengkap" required />

        <small class="text-muted">
            Nama lengkap pengguna.
        </small>

    </x-inputs.group>

    {{-- NIK --}}
    <x-inputs.group class="col-md-5 mb-3">

        <label class="form-label fw-semibold">
            <i class="ti tabler-id me-1"></i>
            NIK
        </label>

        <x-inputs.text name="nik" :value="old('nik', $editing ? $user->nik : '')" maxlength="255" placeholder="Masukkan NIK" required />

        <small class="text-muted">
            Nomor Induk Kependudukan.
        </small>

    </x-inputs.group>

    {{-- Email --}}
    <x-inputs.group class="col-md-6 col-lg-4 mb-3">

        <label class="form-label fw-semibold">
            <i class="ti tabler-mail me-1"></i>
            Email
        </label>

        <x-inputs.email name="email" :value="old('email', $editing ? $user->email : '')" maxlength="255" placeholder="nama@email.com" />

        <small class="text-muted">
            Opsional.
        </small>

    </x-inputs.group>

    {{-- Password --}}
    <x-inputs.group class="col-md-6 col-lg-4 mb-3">

        <label class="form-label fw-semibold">
            <i class="ti tabler-lock me-1"></i>
            Password
        </label>

        <x-inputs.password name="password" maxlength="255"
            placeholder="{{ $editing ? 'Kosongkan jika tidak diubah' : 'Masukkan password' }}" :required="!$editing" />

        @if ($editing)
            <small class="text-muted">
                Kosongkan jika password tidak ingin diubah.
            </small>
        @endif

    </x-inputs.group>

    {{-- Role --}}
    <x-inputs.group class="col-md-6 col-lg-2 mb-3">

        <label class="form-label fw-semibold">
            <i class="ti tabler-user-shield me-1"></i>
            Role
        </label>

        <x-inputs.select name="role" class=" form-select select2">

            @php
                $selected = old('role', $editing ? $user->role : '');
            @endphp

            <option value="warga" {{ $selected == 'warga' ? 'selected' : '' }}>
                Warga
            </option>

            <option value="admin" {{ $selected == 'admin' ? 'selected' : '' }}>
                Admin
            </option>

            <option value="kepdes" {{ $selected == 'kepdes' ? 'selected' : '' }}>
                Kepala Desa
            </option>

        </x-inputs.select>

    </x-inputs.group>

    {{-- Status --}}
    <x-inputs.group class="col-md-6 col-lg-2 mb-3">

        <label class="form-label fw-semibold">
            <i class="ti tabler-circle-check me-1"></i>
            Status
        </label>

        <x-inputs.select name="status" class=" form-select select2">

            @php
                $selected = old('status', $editing ? $user->status : '');
            @endphp

            <option value="requested" {{ $selected == 'requested' ? 'selected' : '' }}>
                Requested
            </option>

            <option value="registered" {{ $selected == 'registered' ? 'selected' : '' }}>
                Registered
            </option>

        </x-inputs.select>

    </x-inputs.group>

    {{-- Role Assignment --}}
    <div class="col-12 mt-3">

        <div class="card border shadow-none bg-lighter">

            <div class="card-body">

                <h6 class="mb-3">
                    <i class="ti tabler-shield-lock me-2"></i>
                    Assign Roles
                </h6>

                <div class="row">

                    @foreach ($roles as $role)
                        <div class="col-md-4 col-lg-3 mb-2">

                            <x-inputs.checkbox id="role{{ $role->id }}" name="roles[]"
                                label="{{ ucfirst($role->name) }}" value="{{ $role->id }}" :checked="isset($user) ? $user->hasRole($role) : false"
                                :add-hidden-value="false" />

                        </div>
                    @endforeach

                </div>

            </div>

        </div>

    </div>
</div>
