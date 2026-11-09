<?php

namespace App\Http\Controllers;

use App\Http\Requests\KabupatenStoreRequest;
use App\Http\Requests\KabupatenUpdateRequest;
use App\Models\Kabupaten;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KabupatenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = auth()->user();
        
        // Admin utama bisa lihat semua, user biasa hanya daerah mereka
        if ($user->is_main_admin) {
            $kabupatens = Kabupaten::latest()->paginate(10);
        } else {
            $kabupatens = Kabupaten::where('daerah_id', $user->daerah_id)
                ->latest()
                ->paginate(10);
        }
        
        return view('kabupaten.index', compact('kabupatens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('kabupaten.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KabupatenStoreRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $data = $request->validated();

        // Auto-set daerah_id untuk user biasa
        if (!$user->is_main_admin) {
            $data['daerah_id'] = $user->daerah_id;
        }

        Kabupaten::create($data);

        return redirect()->route('kabupaten.index')
            ->with('success', 'Kabupaten berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Kabupaten $kabupaten): View
    {
        // Authorization check
        $this->authorizeKabupaten($kabupaten);
        return view('kabupaten.edit', compact('kabupaten'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KabupatenUpdateRequest $request, Kabupaten $kabupaten): RedirectResponse
    {
        // Authorization check
        $this->authorizeKabupaten($kabupaten);
        
        $data = $request->validated();
        
        // Admin utama bisa ubah daerah_id, user biasa tidak
        $user = auth()->user();
        if (!$user->is_main_admin) {
            unset($data['daerah_id']);
        }

        $kabupaten->update($data);

        return redirect()->route('kabupaten.index')
            ->with('success', 'Kabupaten berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kabupaten $kabupaten): RedirectResponse
    {
        // Authorization check
        $this->authorizeKabupaten($kabupaten);

        $kabupaten->delete();

        return redirect()->route('kabupaten.index')
            ->with('success', 'Kabupaten berhasil dihapus.');
    }

    /**
     * Check if user has permission to access this kabupaten
     */
    private function authorizeKabupaten(Kabupaten $kabupaten): void
    {
        $user = auth()->user();
        
        // Admin utama bisa akses semua
        if ($user->is_main_admin) {
            return;
        }

        // User biasa hanya bisa akses daerah mereka
        if ($kabupaten->daerah_id !== $user->daerah_id) {
            abort(403, 'Anda tidak memiliki akses ke kabupaten ini.');
        }
    }
}
