<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Pengajuan;
use App\Models\JenisPengajuan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $user = auth()->user();

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $data = [];

        /*
        |--------------------------------------------------------------------------
        | WARGA (Filter form disembunyikan di view, jadi tidak perlu difilter)
        |--------------------------------------------------------------------------
        */
        if ($user->hasRole('warga')) {
            $data['totalPengajuan'] = Pengajuan::where('user_id', $user->id)->count();
            $data['pendingPengajuan'] = Pengajuan::where('user_id', $user->id)->where('status', 'menunggu')->count();
            $data['approvedPengajuan'] = Pengajuan::where('user_id', $user->id)->where('status', 'disetujui')->count();
            $data['rejectedPengajuan'] = Pengajuan::where('user_id', $user->id)->where('status', 'ditolak')->count();

            $data['latestPengajuan'] = Pengajuan::with('jenisPengajuan')
                ->where('user_id', $user->id)
                ->latest()->take(5)->get();

            $data['readySurat'] = Surat::with('pengajuan.jenisPengajuan')
                ->where('user_id', $user->id)
                ->where('status', 'disetujui')
                ->latest()->take(5)->get();
        }

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */
        if ($user->hasRole('super-admin|admin')) {
            // Buat base query yang sudah memuat filter tanggal
            $basePengajuanAdmin = Pengajuan::query()
                ->when($startDate, fn($query) => $query->whereDate('created_at', '>=', $startDate))
                ->when($endDate, fn($query) => $query->whereDate('created_at', '<=', $endDate));

            $data['totalPengajuan'] = (clone $basePengajuanAdmin)->count();
            $data['pendingPengajuan'] = (clone $basePengajuanAdmin)->where('status', 'menunggu')->count();
            $data['processedPengajuan'] = (clone $basePengajuanAdmin)->whereIn('status', ['diproses', 'processed'])->count();
            $data['approvedPengajuan'] = (clone $basePengajuanAdmin)->where('status', 'disetujui')->count();

            $data['latestPengajuan'] = (clone $basePengajuanAdmin)
                ->with(['user', 'jenisPengajuan'])
                ->latest()->take(5)->get();

            // Menghitung jenis surat terbanyak berdasarkan rentang tanggal
            $data['topJenis'] = JenisPengajuan::withCount(['pengajuans' => function ($query) use ($startDate, $endDate) {
                $query->when($startDate, fn($q) => $q->whereDate('created_at', '>=', $startDate))
                    ->when($endDate, fn($q) => $q->whereDate('created_at', '<=', $endDate));
            }])
                ->orderByDesc('pengajuans_count')
                ->take(5)->get();

            $data['urgentPengajuan'] = Pengajuan::with(['user', 'jenisPengajuan'])
                ->where('status', 'menunggu')
                ->whereDate('created_at', '<=', now()->subDays(3))
                // Prioritas tetap difilter berdasarkan end_date jika ada
                ->when($endDate, fn($query) => $query->whereDate('created_at', '<=', $endDate))
                ->latest()->take(5)->get();
        }

        /*
        |--------------------------------------------------------------------------
        | KEPALA DESA
        |--------------------------------------------------------------------------
        */
        if ($user->hasRole('kepdes')) {
            // Buat base query surat yang sudah memuat filter tanggal
            $baseSuratKepdes = Surat::query()
                ->when($startDate, fn($query) => $query->whereDate('created_at', '>=', $startDate))
                ->when($endDate, fn($query) => $query->whereDate('created_at', '<=', $endDate));

            $data['needApproval'] = (clone $baseSuratKepdes)->where('status', 'menunggu')->count();
            $data['approvedThisPeriod'] = (clone $baseSuratKepdes)->where('status', 'disetujui')->count();
            $data['rejectedThisPeriod'] = (clone $baseSuratKepdes)->where('status', 'ditolak')->count();
            $data['totalSurat'] = (clone $baseSuratKepdes)->count();

            $data['approvalList'] = (clone $baseSuratKepdes)
                ->with(['user', 'pengajuan'])
                ->where('status', 'menunggu')
                ->latest()->take(5)->get();
        }

        // Aktivitas terbaru juga ikut terfilter untuk Admin & Kepdes
        $data['recentActivities'] = Surat::with(['user', 'pengajuan'])
            ->when($user->hasRole('warga'), fn($query) => $query->where('user_id', $user->id))
            ->when($startDate, fn($query) => $query->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->whereDate('created_at', '<=', $endDate))
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('data', 'startDate', 'endDate'));
    }
}
