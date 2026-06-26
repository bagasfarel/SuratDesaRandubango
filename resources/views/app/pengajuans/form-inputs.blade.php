@php
    $editing = isset($pengajuan);
@endphp

<div class="row g-4">
    {{-- Informasi Pengajuan --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-file-description me-2"></i>
                Informasi Pengajuan
            </h6>

            <div class="row">

                <x-inputs.group class="col-md-12">

                    <x-inputs.select name="jenis_pengajuan_id" label="Jenis Pengajuan" required>

                        @php
                            $selected = old('jenis_pengajuan_id', $editing ? $pengajuan->jenis_pengajuan_id : '');
                        @endphp

                        <option value="">
                            Pilih Jenis Pengajuan
                        </option>

                        @foreach ($jenisPengajuans as $value => $label)
                            <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>

                                {{ $label }}

                            </option>
                        @endforeach

                    </x-inputs.select>

                </x-inputs.group>

            </div>

        </div>

    </div>

    {{-- Keperluan --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-notes me-2"></i>
                Keperluan Surat
            </h6>

            <x-inputs.group>

                <x-inputs.textarea name="keperluan" label="Keperluan" maxlength="255" rows="5"
                    required>{{ old('keperluan', $editing ? $pengajuan->keperluan : '') }}</x-inputs.textarea>

            </x-inputs.group>

            <div class="alert alert-label-info mb-0">

                <i class="ti tabler-info-circle me-2"></i>

                Jelaskan tujuan penggunaan surat secara singkat dan jelas.

            </div>

        </div>

    </div>

    {{-- Lampiran --}}
    <div class="col-12">

        <div class="border rounded p-4">

            <h6 class="mb-3">
                <i class="ti tabler-paperclip me-2"></i>
                Lampiran Persyaratan
            </h6>

            <div id="dropzone-basic" class="dropzone needsclick">

                <div class="dz-message needsclick">

                    Drop foto di sini atau klik untuk memilih.

                    <span class="note needsclick">
                        JPG, PNG, JPEG maksimal 5 MB.
                    </span>

                </div>

            </div>

            <input type="file" name="data" id="hiddenDataInput" hidden>

            @error('data')
                @include('components.inputs.partials.error')
            @enderror

        </div>

    </div>

    {{-- Status Ditolak --}}
    @if ($editing && $pengajuan->data)
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const dz = Dropzone.forElement('#dropzone-basic');

                let mockFile = {
                    name: 'Lampiran',
                    size: 12345,
                    accepted: true
                };

                dz.emit("addedfile", mockFile);

                dz.emit(
                    "thumbnail",
                    mockFile,
                    "{{ Storage::url($pengajuan->data) }}"
                );

                dz.emit("complete", mockFile);

                dz.files.push(mockFile);

            });
        </script>
    @endif
</div>
