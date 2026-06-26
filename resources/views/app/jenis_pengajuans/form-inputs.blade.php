@php
    $editing = isset($jenisPengajuan);
@endphp

<div class="row g-4">

    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">

                <i class="ti tabler-file-description me-2"></i>

                Informasi Jenis Pengajuan

            </h6>

            <div class="row">

                {{-- Kode --}}
                <x-inputs.group class="col-md-3">

                    <x-inputs.text name="kode" label="Kode Pengajuan" :value="old('kode', $editing ? $jenisPengajuan->kode : '')" maxlength="10"
                        placeholder="SKTM" required />

                    <small class="text-muted">
                        Kode unik untuk jenis pengajuan.
                    </small>

                </x-inputs.group>

                {{-- Nama --}}
                <x-inputs.group class="col-md-9">

                    <x-inputs.text name="nama_pengajuan" label="Nama Pengajuan" :value="old('nama_pengajuan', $editing ? $jenisPengajuan->nama_pengajuan : '')" maxlength="100"
                        placeholder="Surat Keterangan Tidak Mampu" required />

                </x-inputs.group>

                {{-- Persyaratan --}}
                <x-inputs.group class="col-12">

                    <x-inputs.textarea name="persyaratan" label="Persyaratan" rows="5"
                        required>{{ old('persyaratan', $editing ? $jenisPengajuan->persyaratan : '') }}</x-inputs.textarea>

                    <small class="text-muted">
                        Masukkan seluruh persyaratan yang harus dipenuhi warga.
                        Pisahkan dengan koma atau baris baru agar lebih mudah dibaca.
                    </small>

                </x-inputs.group>

            </div>

        </div>

    </div>

</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const kodeInput = document.querySelector('input[name="kode"]');

            if (kodeInput) {
                kodeInput.addEventListener('input', function() {
                    this.value = this.value.toUpperCase();
                });
            }

        });
    </script>
@endpush
