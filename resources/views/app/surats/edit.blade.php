@extends('layouts.app')

@section('content')
    <x-form method="PUT" action="{{ route('surats.update', $surat) }}">

        <div class="card mb-4">

            <div class="card-body">

                <div class="d-flex align-items-center">
                    <a href="{{ route('surats.index') }}" class="btn btn-icon btn-label-secondary me-3">

                        <i class="ti tabler-arrow-left"></i>

                    </a>

                    <div>

                        <h4 class="mb-1">
                            <i class="ti tabler-edit me-2"></i>
                            Edit Surat
                        </h4>

                        <small class="text-muted">
                            Perbarui data surat yang telah dibuat.
                        </small>

                    </div>

                </div>

            </div>

        </div>

        <div class="row">

            {{-- LEFT SIDE --}}
            <div class="col-lg-4">

                {{-- Dokumen Pengajuan --}}
                <div class="card mb-4">

                    <div class="card-header">

                        <h6 class="mb-0">
                            <i class="ti tabler-file me-2"></i>
                            Dokumen Pengajuan
                        </h6>

                    </div>

                    <div class="card-body text-center">

                        <img src="{{ Storage::url($pengajuan->data) }}" class="img-fluid rounded border">

                        <div class="text-start mt-3">

                            <label class="fw-semibold">
                                Keperluan
                            </label>

                            <div class="text-muted">
                                {{ $pengajuan->keperluan }}
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Identitas --}}
                <div class="card mb-4">

                    <div class="card-header">

                        <h6 class="mb-0">
                            <i class="ti tabler-user me-2"></i>
                            Data Identitas
                        </h6>

                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">NIK</small>
                                <div>{{ $identitas->nik }}</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Nama</small>
                                <div>{{ $identitas->nama }}</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">TTL</small>
                                <div>
                                    {{ $identitas->tempat_lahir }},
                                    {{ $identitas->tanggal_lahir?->format('d M Y') }}
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Gender</small>
                                <div>{{ $identitas->gender }}</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Agama</small>
                                <div>{{ $identitas->agama }}</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Status</small>
                                <div>{{ $identitas->status }}</div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Dynamic Surat Form --}}
                <div class="card">

                    <div class="card-header">

                        <h6 class="mb-0">
                            <i class="ti tabler-file-description me-2"></i>
                            Data Surat
                        </h6>

                    </div>

                    <div class="card-body">

                        @include('app.surats.forms.' . strtolower($jenisPengajuan->kode))

                    </div>

                </div>

            </div>

            {{-- RIGHT SIDE --}}
            <div class="col-lg-8">

                <div class="card h-100">

                    <div class="card-header">

                        <h6 class="mb-0">
                            <i class="ti tabler-eye me-2"></i>
                            Preview Surat
                        </h6>

                    </div>

                    <div class="card-body">

                        @include('app.surats.preview.' . strtolower($jenisPengajuan->kode))

                    </div>

                    <div class="card-footer text-end">

                        <a href="{{ route('surats.index') }}" class="btn btn-label-secondary">

                            Kembali

                        </a>

                        <button type="submit" class="btn btn-primary">

                            <i class="ti tabler-device-floppy me-1"></i>
                            Update Surat

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </x-form>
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
