@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        @php
            $kode = $surat->pengajuan->jenisPengajuan->kode;
        @endphp

        <div class="row">

            {{-- Preview Surat --}}
            <div class="col-lg-8">

                <div class="card mb-4 ">

                    <div class="card-header d-flex justify-content-between align-items-center">

                        <div>
                            <a href="{{ route('surats.index') }}" class="me-2">
                                <i class="icon ion-md-arrow-back"></i>
                            </a>

                            <strong>
                                Preview Surat
                            </strong>
                        </div>

                    </div>

                    <div class="card-body bg-light">

                        <div class="bg-white shadow-sm mx-auto p-4" style="max-width: 900px; min-height: 1100px;">

                            @if (view()->exists('app.surats.preview.' . strtolower($kode)))
                                @include('app.surats.preview.' . strtolower($kode), [
                                    'surat' => $surat,
                                ])
                            @else
                                <div class="alert alert-warning">
                                    Template surat belum tersedia.
                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">

                <div class="card">

                    <div class="card-body">
                        <h5 class="mb-2">
                            Informasi Surat
                        </h5>
                        <div class="border rounded p-4 mb-3">

                            <div class="mb-2">
                                <small class="text-muted">
                                    Jenis Surat : {{ $surat->pengajuan->jenisPengajuan->kode }}
                                </small>
                            </div>

                            <div class="mb-2">
                                <small class="text-muted">
                                    Pemohon : {{ $surat->pengajuan->user->identitas->nama ?? '-' }}
                                </small>
                            </div>

                            <div class="mb-0">
                                <small class="text-muted">
                                    Tanggal Pengajuan :
                                    {{ $surat->created_at->locale('id')->translatedFormat('d F Y') }}
                                </small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">
                                Status Surat : @if ($surat->status == 'menunggu')
                                    <span class="badge bg-warning">
                                        Menunggu Persetujuan
                                    </span>
                                @elseif($surat->status == 'disetujui')
                                    <span class="badge bg-success">
                                        Disetujui
                                    </span>
                                @elseif($surat->status == 'ditolak')
                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>
                                @endif
                            </small>
                        </div>
                        @if ($surat->status === 'ditolak')
                            <div class="alert alert-danger">
                                <strong>Alasan Penolakan</strong>
                                {{ $surat->alasan }}
                            </div>
                        @endif
                        {{-- Download PDF --}}
                        @if (Auth::user()->role == 'admin' && $surat->status == 'disetujui')
                            <div class="d-grid gap-2 mb-3">
                                <a href="{{ route('surats.download', $surat) }}" class="btn btn-primary">
                                    Download PDF
                                </a>
                            </div>
                        @endif
                        {{-- Approval Kepdes --}}
                        @if (Auth::user()->role == 'kepdes' && $surat->status == 'menunggu')
                            <div class="border rounded p-4 mb-4">
                                <h6 class="mb-2">
                                    Persetujuan Surat
                                </h6>
                                    <form action="{{ route('surats.approve', $surat) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menyetujui surat ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success w-100 mb-2">
                                            Setujui Surat
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-danger w-100" onclick="showRejectForm()">
                                        Tolak Surat
                                    </button>
                            </div>
                            <div id="rejectForm" class="border rounded p-4" style="display:none;">
                                <div>
                                    <h6 class="mb-2">
                                        Form Penolakan
                                    </h6>
                                    <form action="{{ route('surats.reject', $surat) }}" method="POST"
                                        onsubmit="return confirmReject()">
                                        @csrf
                                        @method('PATCH')
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Alasan Penolakan
                                            </label>
                                            <textarea name="alasan" id="alasan" rows="4" class="form-control" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-danger mb-2">
                                            Konfirmasi Tolak
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="hideRejectForm()">
                                            Batal
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                        <div class="mb-2 mt-5">
                            <a href="{{ route('surats.index') }}" class="btn btn-outline-secondary w-100">
                                Kembali
                            </a>
                        </div>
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

        function hideRejectForm() {
            document.getElementById('rejectForm').style.display = 'none';
        }

        function confirmReject() {

            let alasan = document.getElementById('alasan').value.trim();

            if (alasan === '') {
                alert('Alasan penolakan wajib diisi.');
                return false;
            }

            return confirm(
                'Apakah Anda yakin ingin menolak surat ini?'
            );
        }
    </script>
@endpush
