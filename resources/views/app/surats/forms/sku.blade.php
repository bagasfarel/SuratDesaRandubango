<input type="hidden" name="user_id" value="{{ $pengajuan->user_id }}">
<input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">

<div class="row g-4">
    <x-inputs.group class="col-sm-12">
        <x-inputs.text name="nama_pejabat" label="Nama Kepala Desa" :value="'WIWIT SUHARDI'" />
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text name="jabatan" label="Jabatan" :value="'Kepala Desa Randubango'" />
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text name="no_kk" label="Nomor KK" />
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text name="kepala_keluarga" label="Nama Kepala Keluarga" />
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text name="usaha" label="Jenis Usaha" />
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.text name="keperluan" label="Keperluan" :value="$pengajuan->keperluan" />
    </x-inputs.group>
</div>
