<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Surat;
use Illuminate\View\View;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\SuratStoreRequest;
use App\Http\Requests\SuratUpdateRequest;
use App\Models\JenisPengajuan;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
{
    $this->authorize('view-any', Surat::class);

    $search = $request->get('search');
    $perPage = $request->integer('per_page', 10);

    $query = Pengajuan::with(['user', 'surat'])
        ->where('status', 'disetujui')
        ->when($search, function ($q, $search) {
            $q->search($search);
        });

    if (Auth::user()->role == 'warga') {
        $query->where('user_id', auth()->id());
    }

    $surats = $query
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    return view('app.surats.index', compact('surats', 'search'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, Pengajuan $pengajuan): View
    {
        $this->authorize('create', Surat::class);

        $pengajuan->load([
            'user.identitas',
            'jenisPengajuan',
        ]);

        return view('app.surats.create', [
            'pengajuan' => $pengajuan,
            'identitas' => $pengajuan->user->identitas,
            'jenisPengajuan' => $pengajuan->jenisPengajuan,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SuratStoreRequest $request): RedirectResponse
    {
        $this->authorize('create', Surat::class);

        $validated = $request->validated();

        $validated['status'] = 'menunggu';

        $surat = Surat::create($validated);

        return redirect()
            ->route('surats.edit', $surat)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Surat $surat)
    {
        $surat->load([
            'pengajuan',
            'pengajuan.jenisPengajuan',
            'user'
        ]);

        $template = strtolower(
            $surat->pengajuan->jenisPengajuan->kode
        );

        return view('app.surats.show', compact(
            'surat',
            'template'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Surat $surat): View
    {
        $this->authorize('update', $surat);

        $surat->load([
            'user.identitas',
            'pengajuan',
            'pengajuan.jenisPengajuan',
        ]);

        return view('app.surats.edit', [
            'surat' => $surat,
            'pengajuan' => $surat->pengajuan,
            'identitas' => $surat->user->identitas,
            'jenisPengajuan' => $surat->pengajuan->jenisPengajuan,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        SuratUpdateRequest $request,
        Surat $surat
    ): RedirectResponse {
        $this->authorize('update', $surat);

        $validated = $request->validated();

        $surat->update($validated);

        return redirect()
            ->route('surats.edit', $surat)
            ->withSuccess(__('crud.common.saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Surat $surat): RedirectResponse
    {
        $this->authorize('delete', $surat);

        $surat->delete();

        return redirect()
            ->route('surats.index')
            ->withSuccess(__('crud.common.removed'));
    }

    public function approve(Surat $surat)
    {
        if (Auth::user()->role != 'kepdes') {
            abort(403);
        }

        if ($surat->status == 'menunggu') {
            $surat->update([
                'status' => 'disetujui'
            ]);
        }

        return back()->withSuccess('Surat berhasil disetujui.');
    }

    public function reject(Request $request, Surat $surat)
    {
        if (Auth::user()->role != 'kepdes') {
            abort(403);
        }

        $request->validate([
            'alasan' => 'required|string|max:255',
        ]);

        if ($surat->status == 'menunggu') {
            $surat->update([
                'status' => 'ditolak',
                'alasan' => $request->alasan,
            ]);
        }

        return back()->withSuccess('Surat berhasil ditolak.');
    }
    public function download(Surat $surat)
    {

        if (auth()->user()->role !== 'admin' && auth()->id() !== $surat->user_id) {
            abort(403);
        }

        if ($surat->status != 'disetujui') {
            abort(403);
        }

        $template = strtolower(
            $surat->pengajuan->jenisPengajuan->kode
        );

        $pdf = Pdf::loadView(
            'app.surats.preview.' . $template,
            compact('surat')
        );

        return $pdf->stream(
            'surat-' .
                $surat->pengajuan->jenisPengajuan->kode .
                '-' .
                encrypt($surat->id) .
                '.pdf'
        );
    }
}
