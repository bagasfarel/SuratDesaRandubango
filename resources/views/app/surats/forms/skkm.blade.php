<input type="hidden" name="user_id" value="{{ $pengajuan->user_id }}">

<input type="hidden" name="pengajuan_id" value="{{ $pengajuan->id }}">
<x-inputs.group class="col-sm-12">
    <x-inputs.text name="jabatan" label="Jabatan" :value="'Kepala Desa Randubango'" data-preview="jabatan" />
</x-inputs.group>
<x-inputs.group class="col-sm-12">
    <x-inputs.text name="nama_pejabat" label="nama_pejabat" :value="'WIWIT SUHARDI'" data-preview="nama_pejabat" />
</x-inputs.group>
<div id="tanggungan-container">


</div>

<button type="button" id="btn-add-tanggungan" class="btn btn-primary">
    Tambah Tanggungan
</button>

<template id="tanggungan-template">

    <div class="card mb-3 tanggungan-item">

        <div class="card-header d-flex justify-content-between">
            <span class="tanggungan-title">
                Tanggungan
            </span>

            <button type="button" class="btn btn-danger btn-sm remove-tanggungan">
                Hapus
            </button>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-12">
                    <label>NIK</label>

                    <input type="text" data-name="nik" class="form-control">
                </div>

                <div class="col-md-12">
                    <label>Nama</label>

                    <input type="text" data-name="nama" class="form-control">

                </div>

                <div class="col-md-6 mt-3">
                    <label>Jenis Kelamin</label>

                    <select data-name="gender" class="form-control">

                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>

                    </select>
                </div>

                <div class="col-md-6 mt-3">
                    <label>SHDK</label>

                    <input type="text" data-name="shdk" class="form-control">
                </div>

                <div class="col-md-12 mt-3">
                    <label>Tempat / Tanggal Lahir</label>

                    <input type="text" data-name="ttl" class="form-control">
                </div>

            </div>

        </div>

    </div>

</template>
<script>
    let tanggunganIndex = 0;

    function createTanggunganCard() {
        const template = document
            .getElementById('tanggungan-template');

        const clone = template.content.cloneNode(true);

        clone.querySelectorAll('[data-name]')
            .forEach(function(input) {

                const field = input.dataset.name;

                input.name =
                    `tanggungan[${tanggunganIndex}][${field}]`;

            });

        clone.querySelector('.tanggungan-title')
            .textContent =
            `Tanggungan #${tanggunganIndex + 1}`;

        document
            .getElementById('tanggungan-container')
            .appendChild(clone);

        tanggunganIndex++;
    }

    document
        .getElementById('btn-add-tanggungan')
        .addEventListener('click', createTanggunganCard);

    document
        .addEventListener('click', function(e) {

            if (
                e.target.classList.contains(
                    'remove-tanggungan'
                )
            ) {

                e.target
                    .closest('.tanggungan-item')
                    .remove();

            }

        });

    createTanggunganCard();
</script>

