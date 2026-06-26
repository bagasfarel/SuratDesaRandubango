<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\JenisPengajuan;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\JenisPengajuanStoreRequest;
use App\Http\Requests\JenisPengajuanUpdateRequest;

class JenisPengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
{
    $this->authorize('view-any', JenisPengajuan::class);

    $search = $request->get('search');
    $perPage = $request->integer('per_page', 10);

    $jenisPengajuans = JenisPengajuan::query()
        ->when($search, function ($query, $search) {
            $query->search($search);
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    return view('app.jenis_pengajuans.index', compact('jenisPengajuans', 'search'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', JenisPengajuan::class);

        return view('app.jenis_pengajuans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JenisPengajuanStoreRequest $request): RedirectResponse
    {
        $this->authorize('create', JenisPengajuan::class);

        $validated = $request->validated();

        $jenisPengajuan = JenisPengajuan::create($validated);

        return redirect()
            ->route('jenis-pengajuans.edit', $jenisPengajuan)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, JenisPengajuan $jenisPengajuan): View
    {
        $this->authorize('view', $jenisPengajuan);

        return view('app.jenis_pengajuans.show', compact('jenisPengajuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, JenisPengajuan $jenisPengajuan): View
    {
        $this->authorize('update', $jenisPengajuan);

        return view('app.jenis_pengajuans.edit', compact('jenisPengajuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        JenisPengajuanUpdateRequest $request,
        JenisPengajuan $jenisPengajuan
    ): RedirectResponse {
        $this->authorize('update', $jenisPengajuan);

        $validated = $request->validated();

        $jenisPengajuan->update($validated);

        return redirect()
            ->route('jenis-pengajuans.edit', $jenisPengajuan)
            ->withSuccess(__('crud.common.saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        JenisPengajuan $jenisPengajuan
    ): RedirectResponse {
        $this->authorize('delete', $jenisPengajuan);

        $jenisPengajuan->delete();

        return redirect()
            ->route('jenis-pengajuans.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
