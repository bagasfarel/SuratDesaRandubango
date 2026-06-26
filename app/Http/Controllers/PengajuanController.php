<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\JenisPengajuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\PengajuanStoreRequest;
use App\Http\Requests\PengajuanUpdateRequest;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
{
    $this->authorize('view-any', Pengajuan::class);

    $search = $request->get('search');
    $perPage = $request->integer('per_page', 10);

    $pengajuans = Pengajuan::query()
        ->when(Auth::user()->role == 'warga', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->when($search, function ($query, $search) {
            $query->search($search);
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    return view('app.pengajuans.index', compact('pengajuans', 'search'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $this->authorize('create', Pengajuan::class);

        if (!auth()->user()->identitas && auth()->user()->role == 'warga') {
            return redirect()
                ->route('warga-identitas')
                ->with('error', 'Silakan lengkapi data identitas terlebih dahulu.');
        }

        $jenisPengajuans = JenisPengajuan::pluck('kode', 'id');

        return view(
            'app.pengajuans.create',
            compact('jenisPengajuans')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PengajuanStoreRequest $request): RedirectResponse
    {
        $this->authorize('create', Pengajuan::class);

        $validated = $request->validated();

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'menunggu';

        if ($request->hasFile('data')) {
            $validated['data'] = $request->file('data')->store('public');
        }

        $pengajuan = Pengajuan::create($validated);

        return redirect()
            ->route('pengajuans.edit', $pengajuan)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Pengajuan $pengajuan): View
    {
        $this->authorize('view', $pengajuan);

        return view('app.pengajuans.show', compact('pengajuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Pengajuan $pengajuan): View
    {
        $this->authorize('update', $pengajuan);

        $jenisPengajuans = JenisPengajuan::pluck('kode', 'id');

        return view(
            'app.pengajuans.edit',
            compact('pengajuan', 'jenisPengajuans')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        PengajuanUpdateRequest $request,
        Pengajuan $pengajuan
    ): RedirectResponse {
        $this->authorize('update', $pengajuan);

        $validated = $request->validated();
        $validated['status'] = 'menunggu';
        if ($request->hasFile('data')) {
            if ($pengajuan->data) {
                Storage::delete($pengajuan->data);
            }

            $validated['data'] = $request->file('data')->store('public');
        }
        unset($validated['user_id']);
        $pengajuan->update($validated);

        return redirect()
            ->route('pengajuans.edit', $pengajuan)
            ->withSuccess(__('crud.common.saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        Pengajuan $pengajuan
    ): RedirectResponse {
        $this->authorize('delete', $pengajuan);

        if ($pengajuan->data) {
            Storage::delete($pengajuan->data);
        }

        $pengajuan->delete();

        return redirect()
            ->route('pengajuans.index')
            ->withSuccess(__('crud.common.removed'));
    }

    public function approve(Pengajuan $pengajuan)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if ($pengajuan->status === 'menunggu') {
            $pengajuan->update([
                'status' => 'disetujui'
            ]);
        }

        return back()->withSuccess('Pengajuan berhasil disetujui.');
    }

    public function reject(Request $request, Pengajuan $pengajuan)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'keterangan' => 'required|string|max:255',
        ]);

        if ($pengajuan->status === 'menunggu') {
            $pengajuan->update([
                'status' => 'ditolak',
                'keterangan' => $request->keterangan,
            ]);
        }

        return back()->withSuccess('Pengajuan berhasil ditolak.');
    }
}
