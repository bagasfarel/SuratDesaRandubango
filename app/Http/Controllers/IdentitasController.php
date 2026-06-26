<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Identitas;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\IdentitasStoreRequest;
use App\Http\Requests\IdentitasUpdateRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Exception;

class IdentitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $this->authorize('view-any', Identitas::class);

            $search = $request->get('search');
            $perPage = $request->integer('per_page', 10);

            $allIdentitas = Identitas::query()
                ->when($search, function ($query, $search) {
                    $query->search($search);
                })
                ->latest()
                ->paginate($perPage)
                ->withQueryString();

            return view('app.all_identitas.index', compact('allIdentitas', 'search'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to view this resource.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred while fetching identitas: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View|RedirectResponse
    {
        try {
            $this->authorize('create', Identitas::class);

            $users = User::pluck('name', 'id');

            return view('app.all_identitas.create', compact('users'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to create a resource.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IdentitasStoreRequest $request): RedirectResponse
    {
        try {
            $this->authorize('create', Identitas::class);

            $validated = $request->validated();

            $identitas = Identitas::create($validated);

            return redirect()
                ->route('all-identitas.edit', $identitas)
                ->withSuccess(__('crud.common.created'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to create a resource.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors('Database error: ' . $e->getMessage())->withInput();
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred while creating identitas: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Identitas $identitas): View|RedirectResponse
    {
        try {
            $this->authorize('view', $identitas);

            return view('app.all_identitas.show', compact('identitas'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to view this resource.');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->withErrors('Identitas not found.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Identitas $identitas): View|RedirectResponse
    {
        try {
            $this->authorize('update', $identitas);

            $users = User::pluck('name', 'id');

            return view('app.all_identitas.edit', compact('identitas', 'users'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to edit this resource.');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->withErrors('Identitas not found.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        IdentitasUpdateRequest $request,
        Identitas $identitas
    ): RedirectResponse {
        try {
            $this->authorize('update', $identitas);

            $validated = $request->validated();

            $identitas->update($validated);

            return redirect()
                ->route('all-identitas.edit', $identitas)
                ->withSuccess(__('crud.common.saved'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to update this resource.');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->withErrors('Identitas not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors('Database error: ' . $e->getMessage())->withInput();
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred while updating identitas: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the warga's own identitas (show or edit form based on existing data).
     */
    public function wargaIdentitas(Request $request): View|RedirectResponse
    {
        try {
            // Only warga can access this
            if (auth()->user()->role != 'warga') {
                throw new AuthorizationException('Only warga users can access this resource.');
            }

            $user = auth()->user();
            $identitas = Identitas::where('user_id', $user->id)->first();

            if ($identitas) {
                return view('app.all_identitas.warga-show', compact('identitas', 'user'));
            }

            return view('app.all_identitas.warga-create', compact('user'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to access this resource.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Store warga's identitas data.
     */
    public function wargaStore(IdentitasStoreRequest $request): RedirectResponse
    {
        try {
            // Only warga can access this
            if (auth()->user()->role !== 'warga') {
                throw new AuthorizationException('Only warga users can access this resource.');
            }

            $validated = $request->validated();
            $validated['user_id'] = auth()->user()->id;

            $identitas = Identitas::create($validated);

            return redirect()
                ->route('warga-identitas')
                ->withSuccess(__('crud.common.created'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to access this resource.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors('Database error: ' . $e->getMessage())->withInput();
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred while creating identitas: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing warga's identitas.
     */
    public function wargaEdit(Request $request): View|RedirectResponse
    {
        try {
            // Only warga can access this
            if (auth()->user()->role !== 'warga') {
                throw new AuthorizationException('Only warga users can access this resource.');
            }

            $user = auth()->user();
            $identitas = Identitas::where('user_id', $user->id)->firstOrFail();

            return view('app.all_identitas.warga-edit', compact(['identitas', 'user']));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to access this resource.');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->withErrors('Identitas not found. Please create one first.');
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred: ' . $e->getMessage());
        }
    }

    /**
     * Update warga's identitas in storage.
     */
    public function wargaUpdate(IdentitasUpdateRequest $request): RedirectResponse
    {
        try {
            // Only warga can access this
            if (auth()->user()->role !== 'warga') {
                throw new AuthorizationException('Only warga users can access this resource.');
            }

            $user = auth()->user();
            $identitas = Identitas::where('user_id', $user->id)->firstOrFail();
            $validated = $request->validated();

            if (empty($validated['nik'])) {
                unset($validated['nik']);
            }

            $identitas->update($validated);


            return redirect()
                ->route('warga-identitas')
                ->withSuccess(__('crud.common.saved'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to access this resource.');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->withErrors('Identitas not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors('Database error: ' . $e->getMessage())->withInput();
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred while updating identitas: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        Identitas $identitas
    ): RedirectResponse {
        try {
            $this->authorize('delete', $identitas);

            $identitas->delete();

            return redirect()
                ->route('all-identitas.index')
                ->withSuccess(__('crud.common.removed'));
        } catch (AuthorizationException $e) {
            return redirect()->back()->withErrors('You are not authorized to delete this resource.');
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->withErrors('Identitas not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors('Database error: ' . $e->getMessage());
        } catch (Exception $e) {
            return redirect()->back()->withErrors('An error occurred while deleting identitas: ' . $e->getMessage());
        }
    }
}
