@extends('layouts.app')

@section('content')
    <div class="card mb-4">

        <div class="card-body">

            <div class="d-flex align-items-center">

                <a href="{{ route('surats.index') }}" class="btn btn-icon btn-label-secondary me-3">

                    <i class="ti tabler-arrow-left"></i>

                </a>

                <div>

                    <h4 class="mb-1">
                        <i class="ti tabler-file-plus me-2"></i>
                        Buat Surats Baru
                    </h4>

                    <small class="text-muted">
                        Lengkapi data surat sesuai kebutuhan dan data.
                    </small>

                </div>

            </div>

        </div>

    </div>
    <form method="POST" action="{{ route('surats.store') }}">
        @csrf

        <div class="row g-4">

            <div class="col-md-5">
                <div class="card mb-3">
                    <div class="card-header">
                        Dokumen Pengajuan
                    </div>

                    <div class="card-body text-center">

                        <img src="{{ Storage::url($pengajuan->data) }}" class="img-fluid rounded">

                        <div class="text-left mt-3">
                            <strong>Keperluan</strong><br>
                            {{ $pengajuan->keperluan }}
                        </div>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-header">
                        Data Identitas
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6 mb-2">
                                <strong>NIK</strong><br>
                                {{ $identitas->nik }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong>Nama</strong><br>
                                {{ $identitas->nama }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong>TTL</strong><br>
                                {{ $identitas->tempat_lahir }},
                                {{ $identitas->tanggal_lahir?->format('d M Y') }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong>Gender</strong><br>
                                {{ $identitas->gender }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong>Agama</strong><br>
                                {{ $identitas->agama }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong>Status</strong><br>
                                {{ $identitas->status }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong>Pekerjaan</strong><br>
                                {{ $identitas->pekerjaan }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <strong>Kewarganegaraan</strong><br>
                                {{ $identitas->kewarganegaraan }}
                            </div>

                        </div>

                    </div>
                </div>
                <div class="card">

                    <div class="card-header">
                        Data Surat
                    </div>

                    <div class="card-body">

                        @include('app.surats.forms.' . strtolower($jenisPengajuan->kode))

                    </div>

                </div>
            </div>
            <div class="col-lg-7">
                <div class="card sticky-top" style="top: 20px">

                    <div class="card-header">
                        Preview Surat
                    </div>

                    <div class="card-body">

                        @include('app.surats.preview.' . strtolower($jenisPengajuan->kode))

                    </div>

                    <div class="card-footer text-end">

                        <a href="{{ route('surats.index') }}" class="btn btn-secondary">

                            Kembali

                        </a>

                        <button type="submit" class="btn btn-primary">

                            Simpan Surat

                        </button>

                    </div>

                </div>

            </div>
        </div>
    </form>
@endsection
@push('scripts')
    <script>
        function updatePreview() {

            document.querySelectorAll('[data-preview]').forEach(function(el) {

                const key = el.getAttribute('data-preview');

                const input = document.querySelector(`[name="${key}"]`);

                if (input) {
                    el.innerText = input.value;
                }
            });

            // STATIC DATA (dari Laravel)
            const identitas = @json($identitas);

            const mapping = {
                nama: identitas.nama,
                pemohon: identitas.nama,
                nik: identitas.nik,
                ttl: identitas.tempat_lahir + ', ' +
                    new Date(identitas.tanggal_lahir).toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'long',
                        year: 'numeric'
                    }),
                gender: identitas.gender,
                agama: identitas.agama,
                pekerjaan: identitas.pekerjaan,
                alamat: identitas.alamat,
                status: identitas.status,
                kewarganegaraan: identitas.kewarganegaraan
            };

            Object.keys(mapping).forEach(function(key) {
                const el = document.querySelector(`[data-preview="${key}"]`);
                if (el) {
                    el.innerText = mapping[key] ?? '';
                }
            });

            // KEPUTUSAN / KEPERLUAN
            const keperluanEl = document.querySelector('[data-preview="keperluan"]');
            if (keperluanEl) keperluanEl.innerText = @json($pengajuan->keperluan);

            // TANGGAL
            const tanggalEl = document.querySelector('[data-preview="tanggal"]');
            if (tanggalEl) {
                const now = new Date();
                tanggalEl.innerText = now.toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });
            }

            renderTanggungan();
        }

        document.addEventListener('input', updatePreview);
        document.addEventListener('change', updatePreview);

        document.addEventListener('DOMContentLoaded', function() {
            updatePreview(); // initial render
        });

        function renderTanggungan() {

            const tbody = document.getElementById('tanggungan-body');

            if (!tbody) return;

            tbody.innerHTML = '';

            const inputs = document.querySelectorAll('.tanggungan-item');

            inputs.forEach((item, index) => {

                const nik = item.querySelector('[data-name="nik"]')?.value || '';
                const nama = item.querySelector('[data-name="nama"]')?.value || '';
                const gender = item.querySelector('[data-name="gender"]')?.value || '';
                const ttl = item.querySelector('[data-name="ttl"]')?.value || '';
                const shdk = item.querySelector('[data-name="shdk"]')?.value || '';

                tbody.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${nik}</td>
                <td>${nama}</td>
                <td>${gender}</td>
                <td>${ttl}</td>
                <td>${shdk}</td>
            </tr>
        `;
            });
        }
    </script>
@endpush
