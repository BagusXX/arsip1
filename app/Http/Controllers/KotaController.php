<?php

namespace App\Http\Controllers;

use App\Http\Requests\KotaStoreRequest;
use App\Http\Requests\KotaUpdateRequest;
use App\Models\Kota;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $user = auth()->user();
        
        // Admin utama bisa lihat semua, user biasa hanya daerah mereka
        if ($user->is_main_admin) {
            $kotas = Kota::latest()->paginate(10);
        } else {
            $kotas = Kota::where('daerah_id', $user->daerah_id)
                ->latest()
                ->paginate(10);
        }
        
        return view('kota.index', compact('kotas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('kota.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KotaStoreRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $data = $request->validated();

        // Auto-set daerah_id untuk user biasa
        if (!$user->is_main_admin) {
            $data['daerah_id'] = $user->daerah_id;
        }

        Kota::create($data);

        return redirect()->route('kota.index')
            ->with('success', 'Kota berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Kota $kota): View
    {
        // Authorization check
        $this->authorizeKota($kota);
        return view('kota.edit', compact('kota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KotaUpdateRequest $request, Kota $kota): RedirectResponse
    {
        // Authorization check
        $this->authorizeKota($kota);
        
        $data = $request->validated();
        
        // Admin utama bisa ubah daerah_id, user biasa tidak
        $user = auth()->user();
        if (!$user->is_main_admin) {
            unset($data['daerah_id']);
        }

        $kota->update($data);

        return redirect()->route('kota.index')
            ->with('success', 'Kota berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kota $kota): RedirectResponse
    {
        // Authorization check
        $this->authorizeKota($kota);

        $kota->delete();

        return redirect()->route('kota.index')
            ->with('success', 'Kota berhasil dihapus.');
    }

    /**
     * Check if user has permission to access this kota
     */
    private function authorizeKota(Kota $kota): void
    {
        $user = auth()->user();
        
        // Admin utama bisa akses semua
        if ($user->is_main_admin) {
            return;
        }

        // User biasa hanya bisa akses daerah mereka
        if ($kota->daerah_id !== $user->daerah_id) {
            abort(403, 'Anda tidak memiliki akses ke kota ini.');
        }
    }
}
