@php
    $editing = isset($identitas);
@endphp

<div class="row g-4">

    <input type="hidden" name="user_id" value="{{ old('user_id', $editing ? $identitas->user_id : $user->id) }}">

    {{-- Informasi Dasar --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-user me-2"></i>
                Informasi Dasar
            </h6>

            <div class="row g-4">

                <x-inputs.group class="col-md-6">

                    <x-inputs.text name="nik" label="NIK" :value="old('nik', $editing ? $identitas->nik : $user->nik)" maxlength="16"
                        placeholder="Masukkan NIK" required />

                </x-inputs.group>

                <x-inputs.group class="col-md-6">

                    <x-inputs.text name="nama" label="Nama Lengkap" :value="old('nama', $editing ? $identitas->nama : $user->name)" maxlength="100"
                        placeholder="Masukkan nama lengkap" required />

                </x-inputs.group>

                <x-inputs.group class="col-md-4">

                    <x-inputs.select name="gender" label="Jenis Kelamin" required>

                        @php
                            $selected = old('gender', $editing ? $identitas->gender : '');
                        @endphp

                        <option value="">
                            Pilih Jenis Kelamin
                        </option>

                        <option value="male" {{ $selected == 'male' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="female" {{ $selected == 'female' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </x-inputs.select>

                </x-inputs.group>

                <x-inputs.group class="col-md-4">

                    <x-inputs.text name="agama" label="Agama" :value="old('agama', $editing ? $identitas->agama : '')" placeholder="Contoh: Islam"
                        required />

                </x-inputs.group>

                <x-inputs.group class="col-md-4">

                    <x-inputs.text name="pekerjaan" label="Pekerjaan" :value="old('pekerjaan', $editing ? $identitas->pekerjaan : '')" placeholder="Masukkan pekerjaan"
                        required />

                </x-inputs.group>

            </div>

        </div>

    </div>

    {{-- Data Kelahiran --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-cake me-2"></i>
                Data Kelahiran
            </h6>

            <div class="row g-4">

                <x-inputs.group class="col-md-6">

                    <x-inputs.text name="tempat_lahir" label="Tempat Lahir" :value="old('tempat_lahir', $editing ? $identitas->tempat_lahir : '')"
                        placeholder="Masukkan tempat lahir" required />

                </x-inputs.group>

                <x-inputs.group class="col-md-6">

                    <x-inputs.date name="tanggal_lahir" label="Tanggal Lahir"
                        value="{{ old('tanggal_lahir', $editing ? optional($identitas->tanggal_lahir)->format('Y-m-d') : '') }}"
                        required />

                </x-inputs.group>

            </div>

        </div>

    </div>

    {{-- Status Kependudukan --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-id-badge me-2"></i>
                Status Kependudukan
            </h6>

            <div class="row g-4">

                <x-inputs.group class="col-md-6">

                    <x-inputs.select name="kewarganegaraan" label="Kewarganegaraan" required>

                        @php
                            $selected = old('kewarganegaraan', $editing ? $identitas->kewarganegaraan : '');
                        @endphp

                        <option value="">
                            Pilih Kewarganegaraan
                        </option>

                        <option value="WNI" {{ $selected == 'WNI' ? 'selected' : '' }}>
                            WNI
                        </option>

                        <option value="WNA" {{ $selected == 'WNA' ? 'selected' : '' }}>
                            WNA
                        </option>

                    </x-inputs.select>

                </x-inputs.group>

                <x-inputs.group class="col-md-6">

                    <x-inputs.select name="status" label="Status Perkawinan" required>

                        @php
                            $selected = old('status', $editing ? $identitas->status : '');
                        @endphp

                        <option value="">
                            Pilih Status
                        </option>

                        <option value="belum kawin" {{ $selected == 'belum kawin' ? 'selected' : '' }}>
                            Belum Kawin
                        </option>

                        <option value="kawin" {{ $selected == 'kawin' ? 'selected' : '' }}>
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

                <x-inputs.textarea name="alamat" label="Alamat" rows="3"
                    required>{{ old('alamat', $editing ? $identitas->alamat : '') }}</x-inputs.textarea>

            </x-inputs.group>

        </div>

    </div>

</div>
