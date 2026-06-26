@extends('layouts.app')

{{-- Pastikan Anda memuat library icon seperti Tabler Icons (ti) atau Boxicons (bx) bawaan Vuexy --}}

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- ===================================================== --}}
        {{-- WELCOME BANNER --}}
        {{-- ===================================================== --}}
        <div class="card bg-primary text-white mb-4 border-0 shadow-sm overflow-hidden">
            <div class="card-body p-4 position-relative">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                            <i class="ti tabler-building-community me-1"></i> SIPADES
                        </span>
                        <h2 class="text-white mb-2 fw-bold">
                            Selamat Datang, {{ auth()->user()->name }} 👋
                        </h2>
                        <p class="mb-0 opacity-75 fs-5">
                            Sistem Informasi Pelayanan Administrasi Surat Desa
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="bg-white bg-opacity-25 rounded p-3 d-inline-block text-start shadow-sm">
                            <h5 class="text-black mb-0 fw-bold">
                                <i class="ti tabler-calendar me-1"></i> {{ now()->translatedFormat('l') }}
                            </h5>
                            <small class="text-black opacity-75">
                                {{ now()->translatedFormat('d F Y') }}
                            </small>
                        </div>
                    </div>
                </div>
                {{-- Optional: Latar belakang dekoratif ilustrasi --}}
                {{-- <div class="position-absolute bottom-0 end-0 opacity-25 me-4 mb-2 d-none d-md-block">
                    <i class="ti tabler-mail" style="font-size: 8rem;"></i>
                </div> --}}
            </div>
        </div>

        {{-- ALERT PROFIL (WARGA) --}}
        @role('warga')
            @if (!auth()->user()->identitas)
                <div class="alert alert-warning alert-dismissible d-flex align-items-baseline" role="alert">
                    <span class="alert-icon alert-icon-lg text-warning me-2">
                        <i class="ti tabler-user-exclamation ti-sm"></i>
                    </span>
                    <div class="d-flex flex-column ps-1">
                        <h5 class="alert-heading mb-1">Profil Belum Lengkap</h5>
                        <p class="mb-2">Lengkapi data identitas terlebih dahulu sebelum Anda dapat mengajukan surat.</p>
                        <a href="{{ route('warga-identitas.edit') }}" class="btn btn-warning btn-sm align-self-start">
                            <i class="ti tabler-edit me-1"></i> Lengkapi Sekarang
                        </a>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        @endrole

        {{-- ALERT KEPDES --}}
        @role('kepdes')
            @if ($data['needApproval'] > 0)
                <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                    <span class="alert-icon me-2">
                        <i class="ti tabler-bell-ringing"></i>
                    </span>
                    <div>
                        Terdapat <strong>{{ $data['needApproval'] }}</strong> pengajuan surat yang menunggu persetujuan Anda.
                    </div>
                </div>
            @endif
        @endrole

        {{-- ===================================================== --}}
        {{-- FILTER PENCARIAN (ADMIN / KEPDES) --}}
        {{-- ===================================================== --}}
        @hasanyrole('super-admin|admin|kepdes')
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label text-muted">Tanggal Mulai</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="ti tabler-calendar"></i></span>
                                <input type="date" name="start_date" value="{{ request('start_date') }}"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted">Tanggal Akhir</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="ti tabler-calendar"></i></span>
                                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="ti tabler-filter me-1"></i> Filter Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endhasanyrole

        {{-- ===================================================== --}}
        {{-- AKSES CEPAT (QUICK ACTIONS) --}}
        {{-- ===================================================== --}}
        <div class="row g-4 mb-4">
            @role('warga')
                <div class="col-md-4">
                    <a href="{{ route('pengajuans.create') }}"
                        class="card bg-label-primary shadow-none border-0 h-100 transition-hover">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
                            <div class="avatar avatar-md mb-3">
                                <span class="avatar-initial rounded-circle bg-primary"><i class="ti tabler-plus"></i></span>
                            </div>
                            <h5 class="text-primary mb-0">Buat Pengajuan</h5>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('pengajuans.index') }}"
                        class="card bg-label-success shadow-none border-0 h-100 transition-hover">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
                            <div class="avatar avatar-md mb-3">
                                <span class="avatar-initial rounded-circle bg-success"><i class="ti tabler-history"></i></span>
                            </div>
                            <h5 class="text-success mb-0">Riwayat Pengajuan</h5>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('warga-identitas') }}"
                        class="card bg-label-info shadow-none border-0 h-100 transition-hover">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-4">
                            <div class="avatar avatar-md mb-3">
                                <span class="avatar-initial rounded-circle bg-info"><i class="ti tabler-user"></i></span>
                            </div>
                            <h5 class="text-info mb-0">Profil Saya</h5>
                        </div>
                    </a>
                </div>
            @endrole

            @role('super-admin|admin')
                @php
                    $adminMenus = [
                        [
                            'route' => 'pengajuans.index',
                            'color' => 'primary',
                            'icon' => 'tabler-check',
                            'label' => 'Verifikasi',
                        ],
                        [
                            'route' => 'surats.index',
                            'color' => 'success',
                            'icon' => 'tabler-mail',
                            'label' => 'Kelola Surat',
                        ],
                        ['route' => 'users.index', 'color' => 'info', 'icon' => 'tabler-users', 'label' => 'Pengguna'],
                        [
                            'route' => 'jenis-pengajuans.index',
                            'color' => 'warning',
                            'icon' => 'tabler-category',
                            'label' => 'Jenis Surat',
                        ],
                    ];
                @endphp
                @foreach ($adminMenus as $menu)
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route($menu['route']) }}"
                            class="card bg-label-{{ $menu['color'] }} shadow-none border-0 h-100">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-3">
                                <div class="avatar avatar-sm mb-2">
                                    <span class="avatar-initial rounded-circle bg-{{ $menu['color'] }}"><i
                                            class="ti {{ $menu['icon'] }}"></i></span>
                                </div>
                                <span class="text-{{ $menu['color'] }} fw-semibold">{{ $menu['label'] }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endrole

            @role('kepdes')
                <div class="col-md-6">
                    <a href="{{ route('pengajuans.index') }}" class="card bg-label-primary shadow-none border-0 h-100">
                        <div class="card-body d-flex align-items-center p-3">
                            <div class="avatar avatar-md me-3"><span class="avatar-initial rounded-circle bg-primary"><i
                                        class="ti tabler-file-description"></i></span></div>
                            <h5 class="text-primary mb-0">Daftar Pengajuan</h5>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('surats.index') }}" class="card bg-label-success shadow-none border-0 h-100">
                        <div class="card-body d-flex align-items-center p-3">
                            <div class="avatar avatar-md me-3"><span class="avatar-initial rounded-circle bg-success"><i
                                        class="ti tabler-mail"></i></span></div>
                            <h5 class="text-success mb-0">Kelola Surat</h5>
                        </div>
                    </a>
                </div>
            @endrole
        </div>

        {{-- ===================================================== --}}
        {{-- STATISTIK CARDS (VUEXY STYLE) --}}
        {{-- ===================================================== --}}
        <div class="row g-4 mb-4">
            @php
                $stats = [];
                if (auth()->user()->hasRole('warga')) {
                    $stats = [
                        [
                            'title' => 'Total Pengajuan',
                            'value' => $data['totalPengajuan'],
                            'icon' => 'tabler-files',
                            'color' => 'primary',
                        ],
                        [
                            'title' => 'Menunggu',
                            'value' => $data['pendingPengajuan'],
                            'icon' => 'tabler-clock',
                            'color' => 'warning',
                        ],
                        [
                            'title' => 'Disetujui',
                            'value' => $data['approvedPengajuan'],
                            'icon' => 'tabler-check',
                            'color' => 'success',
                        ],
                        [
                            'title' => 'Ditolak',
                            'value' => $data['rejectedPengajuan'],
                            'icon' => 'tabler-x',
                            'color' => 'danger',
                        ],
                    ];
                } elseif (auth()->user()->hasRole('super-admin|admin')) {
                    $stats = [
                        [
                            'title' => 'Total Pengajuan',
                            'value' => $data['totalPengajuan'],
                            'icon' => 'tabler-files',
                            'color' => 'primary',
                        ],
                        [
                            'title' => 'Pending',
                            'value' => $data['pendingPengajuan'],
                            'icon' => 'tabler-clock',
                            'color' => 'warning',
                        ],
                        [
                            'title' => 'Diproses',
                            'value' => $data['processedPengajuan'],
                            'icon' => 'tabler-loader',
                            'color' => 'info',
                        ],
                        [
                            'title' => 'Selesai',
                            'value' => $data['approvedPengajuan'],
                            'icon' => 'tabler-check',
                            'color' => 'success',
                        ],
                    ];
                } elseif (auth()->user()->hasRole('kepdes')) {
                    $stats = [
                        [
                            'title' => 'Menunggu Persetujuan',
                            'value' => $data['needApproval'],
                            'icon' => 'tabler-clock',
                            'color' => 'warning',
                        ],
                        [
                            'title' => 'Telah Disetujui',
                            'value' => $data['approvedThisPeriod'],
                            'icon' => 'ti-check',
                            'color' => 'success',
                        ],
                        [
                            'title' => 'Telah Ditolak',
                            'value' => $data['rejectedThisPeriod'],
                            'icon' => 'ti-x',
                            'color' => 'danger',
                        ],
                        [
                            'title' => 'Total Surat',
                            'value' => $data['totalSurat'],
                            'icon' => 'tabler-files',
                            'color' => 'primary',
                        ],
                    ];
                }
            @endphp

            @foreach ($stats as $stat)
                <div class="col-sm-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="content-left">
                                    <span class="text-muted">{{ $stat['title'] }}</span>
                                    <div class="d-flex align-items-end mt-2">
                                        <h3 class="mb-0 me-2">{{ $stat['value'] }}</h3>
                                    </div>
                                </div>
                                <span class="badge bg-label-{{ $stat['color'] }} rounded p-2">
                                    <i class="ti {{ $stat['icon'] }} ti-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ===================================================== --}}
        {{-- MAIN CONTENT LAYOUT --}}
        {{-- ===================================================== --}}
        <div class="row">

            {{-- KOLOM KIRI (Tabel Utama) --}}
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center border-bottom pb-3">
                        <h5 class="card-title mb-0">
                            @role('kepdes')
                                Menunggu Persetujuan
                            @else
                                Pengajuan Terbaru
                            @endrole
                        </h5>
                        @role('warga')
                            <a href="{{ route('pengajuans.index') }}" class="btn btn-sm btn-label-primary">Lihat Semua</a>
                        @endrole
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover table-borderless mb-0">
                            <thead class="table-light">
                                <tr>
                                    @hasanyrole('super-admin|admin|kepdes')
                                        <th>Pemohon</th>
                                    @endhasanyrole
                                    <th>Jenis Surat</th>
                                    @role('kepdes')
                                        <th>Tanggal</th>
                                    @else
                                        <th>Status</th>
                                    @endrole
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @php
                                    $tableData = auth()->user()->hasRole('kepdes')
                                        ? $data['approvalList']
                                        : $data['latestPengajuan'];
                                @endphp

                                @forelse ($tableData as $item)
                                    <tr>
                                        @hasanyrole('super-admin|admin|kepdes')
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-xs me-2">
                                                        <span class="avatar-initial rounded-circle bg-label-secondary">
                                                            {{ substr($item->user?->name ?? 'U', 0, 1) }}
                                                        </span>
                                                    </div>
                                                    <span class="fw-semibold">{{ $item->user?->name }}</span>
                                                </div>
                                            </td>
                                        @endhasanyrole

                                        <td>
                                            <span class="text-heading">
                                                @if (auth()->user()->hasRole('kepdes'))
                                                    {{ $item->pengajuan?->jenisPengajuan?->kode }}
                                                @else
                                                    {{ $item->jenisPengajuan?->nama_pengajuan ?? $item->jenisPengajuan?->kode }}
                                                @endif
                                            </span>
                                        </td>

                                        <td>
                                            @role('kepdes')
                                                <span class="text-muted"><i class="ti tabler-calendar-event me-1"></i>
                                                    {{ $item->created_at->format('d M Y') }}</span>
                                            @else
                                                @php
                                                    $statusColor = match (strtolower($item->status)) {
                                                        'menunggu' => 'warning',
                                                        'disetujui' => 'success',
                                                        'ditolak' => 'danger',
                                                        'diproses' => 'info',
                                                        default => 'secondary',
                                                    };
                                                @endphp
                                                <span class="badge bg-label-{{ $statusColor }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            @endrole
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada data pengajuan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Informasi Desa --}}
                <div class="card shadow-sm border-0 bg-label-secondary card mb-4">
                    <div class="card-body">
                        <h5 class="card-title d-flex align-items-center mb-3">
                            <i class="ti tabler-info-circle me-2 text-primary"></i> Pusat Informasi
                        </h5>
                        <div class="d-flex align-items-center mb-3">
                            <div class="badge bg-white p-2 text-dark shadow-sm me-3">
                                <i class="ti tabler-clock ti-md"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold">Jam Pelayanan</p>
                                <small class="text-muted">Senin - Jumat, 08.00 - 15.00 WIB</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="badge bg-white p-2 text-dark shadow-sm me-3">
                                <i class="ti tabler-phone-call ti-md"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold">Kontak Desa</p>
                                <small class="text-muted">0812-xxxx-xxxx</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (Informasi & Aktivitas) --}}
            <div class="col-lg-4 mb-4">

                {{-- Prioritas / Info (Admin & Warga) --}}
                @role('super-admin|admin')
                    @if ($data['urgentPengajuan']->count())
                        <div class="card border-danger shadow-sm mb-4">
                            <div class="card-header bg-label-danger d-flex align-items-center">
                                <i class="ti tabler-alert-triangle text-danger me-2"></i>
                                <h5 class="card-title text-danger mb-0">Prioritas (Lebih dari 3 Hari)</h5>
                            </div>
                            <div class="card-body pt-3">
                                <ul class="list-unstyled mb-0">
                                    @foreach ($data['urgentPengajuan'] as $item)
                                        <li class="mb-3 d-flex justify-content-between align-items-center pb-2 border-bottom">
                                            <div>
                                                <p class="mb-0 fw-semibold">{{ $item->user?->name }}</p>
                                                <small class="text-muted">{{ $item->jenisPengajuan?->nama_pengajuan }}</small>
                                            </div>
                                            <span
                                                class="badge bg-danger rounded-pill">{{ $item->created_at->diffForHumans() }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                @endrole

                @role('warga')
                    <div class="card shadow-sm mb-4 bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar avatar-md me-3">
                                    <span class="avatar-initial rounded bg-white text-primary"><i
                                            class="ti tabler-mail-fast"></i></span>
                                </div>
                                <h5 class="card-title text-white mb-0">Surat Siap Diambil</h5>
                            </div>
                            @if ($data['readySurat']->count())
                                <ul class="list-unstyled mb-0">
                                    @foreach ($data['readySurat'] as $surat)
                                        <li class="mb-2 pb-2 border-bottom border-white-50 d-flex align-items-center">
                                            <i class="ti tabler-check bg-success rounded-circle me-2 p-1"></i>
                                            {{ $surat->pengajuan?->jenisPengajuan?->nama_pengajuan }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mb-0 opacity-75">Belum ada surat yang selesai diproses saat ini.</p>
                            @endif
                        </div>
                    </div>
                @endrole

                {{-- Aktivitas Terbaru (Timeline Layout) --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">Aktivitas Sistem</h5>
                        <i class="ti tabler-activity text-muted"></i>
                    </div>
                    <div class="card-body pt-2">
                        <ul class="timeline mb-0">
                            @forelse ($data['recentActivities'] as $activity)
                                <li
                                    class="timeline-item timeline-item-transparent ps-4 position-relative border-start pb-3">
                                    <span
                                        class="timeline-point timeline-point-primary position-absolute start-0 translate-middle-x bg-white rounded-circle border border-2 border-primary"
                                        style="width: 12px; height: 12px;"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header mb-1 d-flex justify-content-between">
                                            <h6 class="mb-0 fw-semibold">{{ $activity->user?->name }}</h6>
                                            <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-0 text-muted fs-6">
                                            Mengajukan <span
                                                class="fw-medium text-dark">{{ $activity->pengajuan?->jenisPengajuan?->nama_pengajuan ?? 'Surat' }}</span>
                                        </p>
                                    </div>
                                </li>
                            @empty
                                <li class="text-center text-muted">Belum ada aktivitas tercatat.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>



            </div>
        </div>
    </div>

    <style>
        /* Utilities tambahan jika core Vuexy CSS tidak mencakup ini secara persis */
        .transition-hover {
            transition: all 0.3s ease;
        }

        .transition-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }

        .timeline {
            list-style: none;
            padding: 0;
        }

        .timeline-item {
            border-left: 1px solid #d9dee3;
            padding-left: 1.5rem;
            position: relative;
        }

        .timeline-item:last-child {
            border-left: 0;
        }

        .timeline-point {
            top: 5px;
            left: -1px;
        }
    </style>
@endsection
