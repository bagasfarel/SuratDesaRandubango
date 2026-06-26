@php $editing = isset($surat) @endphp

<div class="row">
    <x-inputs.group class="col-sm-6">
        <x-inputs.select name="user_id" label="User" required readonly>
            @php $selected = old('user_id', ($editing ? $surat->user_id : '')) @endphp
            @foreach($users as $value => $label)
            <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }} >{{ $label }}</option>
            @endforeach
        </x-inputs.select>
    </x-inputs.group>

    <x-inputs.group class="col-sm-6">
        <x-inputs.text
            name="tipe_pengajuan"
            label="Tipe Pengajuan"
            :value="old('tipe_pengajuan', ($editing ? $surat->pengajuan->jenisPengajuan->kode : $jenisPengajuan->kode))"
            maxlength="255"
            placeholder="Pengajuan"
            disabled
        ></x-inputs.text>
    </x-inputs.group>

    <input type="hidden" name="pengajuan_id" value="{{old('pengajuan_id', ($editing ? $surat->pengajuan_id : $pengajuans->id))}}">

    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="keperluan"
            label="Keperluan"
            :value="old('keperluan', ($editing ? $surat->keperluan : ''))"
            maxlength="255"
            placeholder="Keperluan"
        ></x-inputs.text>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="nama_usaha"
            label="Nama Usaha"
            :value="old('nama_usaha', ($editing ? $surat->nama_usaha : ''))"
            maxlength="255"
            placeholder="Nama Usaha"
        ></x-inputs.text>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="rincian"
            label="Rincian"
            :value="old('rincian', ($editing ? $surat->rincian : ''))"
            maxlength="255"
            placeholder="Rincian"
        ></x-inputs.text>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="keterangan"
            label="Keterangan"
            :value="old('keterangan', ($editing ? $surat->keterangan : ''))"
            maxlength="255"
            placeholder="Keterangan"
        ></x-inputs.text>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="nama_pejabat"
            label="Nama Pejabat"
            :value="old('nama_pejabat', ($editing ? $surat->nama_pejabat : ''))"
            maxlength="255"
            placeholder="Nama Pejabat"
        ></x-inputs.text>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="jabatan"
            label="Jabatan"
            :value="old('jabatan', ($editing ? $surat->jabatan : ''))"
            maxlength="255"
            placeholder="Jabatan"
        ></x-inputs.text>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.select name="status" label="Status">
            @php $selected = old('status', ($editing ? $surat->status : 'menunggu')) @endphp
            <option value="menunggu" {{ $selected == 'menunggu' ? 'selected' : '' }} >Menunggu</option>
            <option value="disetujui" {{ $selected == 'disetujui' ? 'selected' : '' }} >Disetujui</option>
            <option value="ditolak" {{ $selected == 'ditolak' ? 'selected' : '' }} >Ditolak</option>
        </x-inputs.select>
    </x-inputs.group>
</div>
