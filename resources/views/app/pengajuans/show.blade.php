@extends('layouts.app')

@section('content')
    <div class="container">

        {{-- Header --}}
        <div class="card mb-4">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>

                        <a href="{{ route('pengajuans.index') }}" class="btn btn-sm btn-label-secondary mb-3">
                            <i class="ti tabler-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <h4 class="mb-1">
                            <i class="ti tabler-file-description me-2"></i>
                            Detail Pengajuan
                        </h4>

                        <small class="text-muted">
                            Informasi lengkap pengajuan surat warga.
                        </small>

                    </div>

                    <div>

                        @php
                            $statusClass = match ($pengajuan->status) {
                                'menunggu' => 'bg-label-warning',
                                'disetujui' => 'bg-label-success',
                                'ditolak' => 'bg-label-danger',
                                default => 'bg-label-secondary',
                            };
                        @endphp

                        <span class="badge {{ $statusClass }} fs-6">
                            {{ ucfirst($pengajuan->status) }}
                        </span>

                    </div>

                </div>

            </div>
        </div>

        <div class="row">

            {{-- Left Side --}}
            <div class="col-lg-4">

                <div class="card mb-4">

                    <div class="card-body text-center">

                        <div class="avatar avatar-xl mx-auto mb-3">

                            <span class="avatar-initial rounded-circle bg-label-primary fs-2">
                                {{ strtoupper(substr(optional($pengajuan->user)->name ?? 'U', 0, 1)) }}
                            </span>

                        </div>

                        <h5 class="mb-1">
                            {{ optional($pengajuan->user)->name ?? '-' }}
                        </h5>

                        <small class="text-muted">
                            Pemohon
                        </small>

                        <hr>

                        <div class="text-start">

                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    Jenis Pengajuan
                                </small>

                                <strong>
                                    {{ optional($pengajuan->jenisPengajuan)->nama_pengajuan ?? '-' }}
                                </strong>
                            </div>

                            <div>
                                <small class="text-muted d-block">
                                    Kode Surat
                                </small>

                                <strong>
                                    {{ optional($pengajuan->jenisPengajuan)->kode ?? '-' }}
                                </strong>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Status Info --}}
                @if ($pengajuan->status == 'ditolak')
                    <div class="card border-danger mb-4">

                        <div class="card-header bg-label-danger mb-2">

                            <h6 class="mb-0 text-danger">
                                <i class="ti tabler-alert-circle me-2"></i>
                                Pengajuan Ditolak
                            </h6>

                        </div>

                        <div class="card-body">
                            <small class="text-muted d-block">
                                    Alasan:
                                </small>
                            <div>
                                {{ $pengajuan->keterangan }}
                            </div>
                        </div>

                    </div>
                @endif

                {{-- Approval Section --}}
                @if (Auth::user()->role == 'admin' && $pengajuan->status == 'menunggu')
                    <div class="card mb-4">

                        <div class="card-header">

                            <h5 class="mb-0">
                                <i class="ti tabler-checkup-list me-2"></i>
                                Validasi Pengajuan
                            </h5>

                        </div>

                        <div class="card-body">

                            <div class="d-flex gap-2 mb-3">

                                <form action="{{ route('pengajuans.approve', $pengajuan) }}" method="POST"
                                    onsubmit="return confirm('Setujui pengajuan ini?')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-success">

                                        <i class="ti tabler-check me-2"></i>
                                        Setujui

                                    </button>

                                </form>

                                <button type="button" class="btn btn-danger" onclick="showRejectForm()">

                                    <i class="ti tabler-x me-2"></i>
                                    Tolak

                                </button>

                            </div>

                            <div id="rejectForm" style="display:none;">

                                <form action="{{ route('pengajuans.reject', $pengajuan) }}" method="POST"
                                    onsubmit="return confirmReject()">

                                    @csrf
                                    @method('PATCH')

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Alasan Penolakan
                                        </label>

                                        <textarea name="keterangan" id="keterangan" class="form-control" rows="4" required></textarea>

                                    </div>

                                    <button type="submit" class="btn btn-danger">

                                        Konfirmasi Penolakan

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>
                @endif

            </div>

            {{-- Right Side --}}
            <div class="col-lg-8">

                {{-- Detail --}}
                <div class="card mb-4">

                    <div class="card-header">

                        <h5 class="mb-0">
                            <i class="ti tabler-info-circle me-2"></i>
                            Informasi Pengajuan
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6 mb-4">

                                <small class="text-muted d-block">
                                    Jenis Pengajuan
                                </small>

                                <strong>
                                    {{ optional($pengajuan->jenisPengajuan)->nama_pengajuan ?? '-' }}
                                </strong>

                            </div>

                            <div class="col-md-6 mb-4">

                                <small class="text-muted d-block">
                                    Status
                                </small>

                                <span class="badge {{ $statusClass }}">
                                    {{ ucfirst($pengajuan->status) }}
                                </span>

                            </div>

                            <div class="col-12">

                                <small class="text-muted d-block mb-1">
                                    Keperluan
                                </small>

                                <div class="border rounded p-3 bg-lighter">

                                    {{ $pengajuan->keperluan }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Dokumen --}}
                <div class="card mb-4">

                    <div class="card-header">

                        <h5 class="mb-0">
                            <i class="ti tabler-paperclip me-2"></i>
                            Dokumen Pendukung
                        </h5>

                    </div>

                    <div class="card-body text-center">

                        @if ($pengajuan->data)
                            <img src="{{ Storage::url($pengajuan->data) }}" class="img-fluid rounded border shadow-sm"
                                style="max-height: 450px;">

                            <div class="mt-3">

                                <a href="{{ Storage::url($pengajuan->data) }}" target="_blank" class="btn btn-primary">

                                    <i class="ti tabler-download me-2"></i>
                                    Lihat Full Size

                                </a>

                            </div>
                        @else
                            <div class="py-5">

                                <i class="ti tabler-photo-off fs-1 text-muted"></i>

                                <p class="mt-2 text-muted">
                                    Tidak ada dokumen yang diunggah.
                                </p>

                            </div>
                        @endif

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function showRejectForm() {
            document.getElementById('rejectForm').style.display = 'block';
        }

        function confirmReject() {

            let keterangan = document.getElementById('keterangan').value.trim();

            if (!keterangan) {
                alert('Alasan penolakan wajib diisi');
                return false;
            }

            return confirm('Yakin ingin menolak pengajuan ini?');
        }
    </script>
@endpush
