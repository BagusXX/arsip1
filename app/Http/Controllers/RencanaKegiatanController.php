<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RencanaKegiatanController extends Controller
{
    /**
     * Tampilkan form edit rencana kegiatan
     */
    public function edit(Kegiatan $rencana): View
    {
        // Pastikan user hanya bisa edit miliknya sendiri
        if ($rencana->user_id !== request()->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke rencana ini.');
        }

        // Tidak bisa edit jika sudah ditandai terealisasi
        if ($rencana->is_realized) {
            abort(403, 'Rencana yang sudah ditandai terealisasi tidak bisa diubah.');
        }

        return view('rencana.edit', compact('rencana'));
    }

    /**
     * Update rencana kegiatan
     */
    public function update(Kegiatan $rencana, Request $request): RedirectResponse
    {
        // Pastikan user hanya bisa update miliknya sendiri
        if ($rencana->user_id !== $request->user()->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke rencana ini.');
        }

        // Tidak bisa update jika sudah ditandai terealisasi
        if ($rencana->is_realized) {
            return redirect()->back()->with('error', 'Rencana yang sudah ditandai terealisasi tidak bisa diubah.');
        }

        $validated = $request->validate([
            'tema' => 'required|string',
            'bidang' => 'required|string',
            'nama_kegiatan' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i',
            'pelaksana' => 'required|string',
            'jumlah_peserta' => 'required|integer|min:0',
            'anggaran' => 'required|integer|min:0',
            'rencana_kegiatan' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $dt = Carbon::createFromFormat('Y-m-d', $validated['tanggal_mulai']);
            $bulan = $dt->format('Y-m');
        } catch (\Throwable $e) {
            $bulan = $rencana->bulan;
        }

        $rencana->update([
            'bulan' => $bulan,
            'tema' => $validated['tema'],
            'bidang' => $validated['bidang'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'pelaksana' => $validated['pelaksana'],
            'jumlah_peserta' => $validated['jumlah_peserta'],
            'anggaran' => $validated['anggaran'],
            'rencana_kegiatan' => $validated['rencana_kegiatan'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('rencana.index', ['bulan' => $bulan])
            ->with('success', 'Rencana kegiatan berhasil diperbarui.');
    }

    /**
     * Tampilkan daftar rencana kegiatan
     */
    public function index(Request $request): View
    {
        $bulan = Carbon::now()->format('Y-m');
        try {
            $bulanLabel = Carbon::createFromFormat('Y-m', $bulan)
                ->locale('id')
                ->translatedFormat('F Y');
        } catch (\Throwable $e) {
            $bulanLabel = $bulan;
        }

        return view('rencana.create', compact('bulan', 'bulanLabel'));
    }

    /**
     * Tampilkan form buat rencana kegiatan baru
     */
    public function create(): View
    {
        $bulan = Carbon::now()->format('Y-m');
        try {
            $bulanLabel = Carbon::createFromFormat('Y-m', $bulan)
                ->locale('id')
                ->translatedFormat('F Y');
        } catch (\Throwable $e) {
            $bulanLabel = $bulan;
        }

        return view('rencana.create', compact('bulan', 'bulanLabel'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tema' => 'required|string',
            'bidang' => 'required|string',
            'nama_kegiatan' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i',
            'pelaksana' => 'required|string',
            'jumlah_peserta' => 'required|integer|min:0',
            'anggaran' => 'required|integer|min:0',
            'rencana_kegiatan' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $dt = Carbon::createFromFormat('Y-m-d', $validated['tanggal_mulai']);
            $bulan = $dt->format('Y-m');
        } catch (\Throwable $e) {
            $bulan = Carbon::now()->format('Y-m');
        }

        Kegiatan::create([
            'bulan' => $bulan,
            'user_id' => $request->user()->id,
            'status' => 'realisasi',
            'rencana_kegiatan' => $validated['rencana_kegiatan'] ?? null,
            'tema' => $validated['tema'],
            'bidang' => $validated['bidang'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'pelaksana' => $validated['pelaksana'],
            'jumlah_peserta' => $validated['jumlah_peserta'],
            'anggaran' => $validated['anggaran'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('monitoring.kegiatan', ['bulan' => $bulan])
            ->with('success', 'Rencana kegiatan disimpan! Sekarang tandai sudah terealisasi dan upload foto bukti kegiatan.');
    }

    /**
     * Tandai rencana kegiatan sebagai siap untuk realisasi (tombol centang)
     * METHOD DEPRECATED - Workflow langsung dari form ke realisasi
     */
    public function markAsReady(Kegiatan $rencana): RedirectResponse
    {
        // This method is no longer needed as tasks go directly to realisasi on creation
        return redirect()->route('monitoring.kegiatan', ['bulan' => $rencana->bulan]);
    }

    /**
     * Hapus rencana kegiatan
     */
    public function destroy(Kegiatan $rencana): RedirectResponse
    {
        // Pastikan user hanya bisa menghapus miliknya sendiri
        if ($rencana->user_id !== request()->user()->id) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke rencana ini.');
        }

        // Hanya bisa menghapus jika masih status planning
        if ($rencana->status !== 'planning') {
            return redirect()->back()->with('error', 'Hanya rencana kegiatan yang belum ditandai yang bisa dihapus.');
        }

        $bulan = $rencana->bulan;
        $rencana->delete();

        return redirect()->route('rencana.index', ['bulan' => $bulan])
            ->with('success', 'Rencana kegiatan berhasil dihapus.');
    }
}
