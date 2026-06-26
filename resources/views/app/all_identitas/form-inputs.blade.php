@php $editing = isset($identitas) @endphp

<div class="row g-4">

    {{-- Data Akun --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-user me-2"></i>
                Data Pengguna
            </h6>

            <div class="row">

                <x-inputs.group class="col-md-6">
                    <x-inputs.select name="user_id" label="User" required class="form-select select2">

                        @php
                            $selected = old('user_id', $editing ? $identitas->user_id : '');
                        @endphp

                        <option value="">Pilih User</option>

                        @foreach ($users as $value => $label)
                            <option value="{{ $value }}"
                                {{ $selected == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach

                    </x-inputs.select>
                </x-inputs.group>

                <x-inputs.group class="col-md-6">
                    <x-inputs.text
                        name="nik"
                        label="NIK"
                        :value="old('nik', $editing ? $identitas->nik : '')"
                        maxlength="16"
                        placeholder="Masukkan NIK"
                        required
                    />
                </x-inputs.group>

            </div>

        </div>

    </div>

    {{-- Data Pribadi --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-id me-2"></i>
                Data Pribadi
            </h6>

            <div class="row">

                <x-inputs.group class="col-md-6">
                    <x-inputs.text
                        name="nama"
                        label="Nama Lengkap"
                        :value="old('nama', $editing ? $identitas->nama : '')"
                        maxlength="100"
                        placeholder="Masukkan nama lengkap"
                        required
                    />
                </x-inputs.group>

                <x-inputs.group class="col-md-3">
                    <x-inputs.select name="gender" label="Jenis Kelamin" class="form-select select2">

                        @php
                            $selected = old('gender', $editing ? $identitas->gender : '');
                        @endphp

                        <option value="">Pilih Jenis Kelamin</option>

                        <option value="male"
                            {{ $selected == 'male' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="female"
                            {{ $selected == 'female' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </x-inputs.select>
                </x-inputs.group>

                <x-inputs.group class="col-md-3">
                    <x-inputs.text
                        name="agama"
                        label="Agama"
                        :value="old('agama', $editing ? $identitas->agama : '')"
                        maxlength="50"
                        placeholder="Islam, Kristen, Hindu..."
                        required
                    />
                </x-inputs.group>

            </div>

        </div>

    </div>

    {{-- Kelahiran --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-cake me-2"></i>
                Informasi Kelahiran
            </h6>

            <div class="row">

                <x-inputs.group class="col-md-6">
                    <x-inputs.text
                        name="tempat_lahir"
                        label="Tempat Lahir"
                        :value="old('tempat_lahir', $editing ? $identitas->tempat_lahir : '')"
                        maxlength="50"
                        placeholder="Masukkan tempat lahir"
                        required
                    />
                </x-inputs.group>

                <x-inputs.group class="col-md-6">
                    <x-inputs.date
                        name="tanggal_lahir"
                        label="Tanggal Lahir"
                        value="{{ old('tanggal_lahir', $editing ? optional($identitas->tanggal_lahir)->format('Y-m-d') : '') }}"
                        required
                    />
                </x-inputs.group>

            </div>

        </div>

    </div>

    {{-- Status Kependudukan --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-building-community me-2"></i>
                Status Kependudukan
            </h6>

            <div class="row">

                <x-inputs.group class="col-md-4">
                    <x-inputs.text
                        name="pekerjaan"
                        label="Pekerjaan"
                        :value="old('pekerjaan', $editing ? $identitas->pekerjaan : '')"
                        maxlength="100"
                        placeholder="Masukkan pekerjaan"
                        required
                    />
                </x-inputs.group>

                <x-inputs.group class="col-md-4">
                    <x-inputs.select name="kewarganegaraan" label="Kewarganegaraan" class="form-select select2">

                        @php
                            $selected = old('kewarganegaraan', $editing ? $identitas->kewarganegaraan : '');
                        @endphp

                        <option value="WNI"
                            {{ $selected == 'WNI' ? 'selected' : '' }}>
                            WNI
                        </option>

                        <option value="WNA"
                            {{ $selected == 'WNA' ? 'selected' : '' }}>
                            WNA
                        </option>

                    </x-inputs.select>
                </x-inputs.group>

                <x-inputs.group class="col-md-4">
                    <x-inputs.select name="status" label="Status Perkawinan" class="form-select select2">

                        @php
                            $selected = old('status', $editing ? $identitas->status : '');
                        @endphp

                        <option value="belum kawin"
                            {{ $selected == 'belum kawin' ? 'selected' : '' }}>
                            Belum Kawin
                        </option>

                        <option value="kawin"
                            {{ $selected == 'kawin' ? 'selected' : '' }}>
                            Kawin
                        </option>

                    </x-inputs.select>
                </x-inputs.group>

            </div>

        </div>

    </div>

    {{-- Alamat --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-map-pin me-2"></i>
                Alamat Domisili
            </h6>

            <x-inputs.group>
                <x-inputs.textarea
                    name="alamat"
                    label="Alamat Lengkap"
                    rows="3"
                >{{ old('alamat', $editing ? $identitas->alamat : '') }}</x-inputs.textarea>
            </x-inputs.group>

        </div>

    </div>

</div>