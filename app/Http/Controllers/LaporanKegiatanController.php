<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Daerah;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanKegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $bulan = $request->query('bulan');
        if (!is_string($bulan) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = Carbon::now()->format('Y-m');
        }

        $user = auth()->user();
        $daerahId = $request->query('daerah');

        // User biasa hanya bisa lihat daerah mereka
        if (!$user->is_main_admin) {
            $daerahId = $user->daerah_id;
        }

        $baseQuery = Kegiatan::query()
            ->where('bulan', $bulan)
            ->where('is_realized', true);  // Hanya tampilkan kegiatan yang sudah terealisasi

        if ($daerahId && is_numeric($daerahId)) {
            $baseQuery->whereHas('user', function ($q) use ($daerahId) {
                $q->where('daerah_id', (int) $daerahId);
            });
        }

        $kegiatans = (clone $baseQuery)
            ->with('user.daerah', 'photos')
            ->orderBy('nama_kegiatan')
            ->paginate(20)
            ->withQueryString();

        $totalPeserta = (int) (clone $baseQuery)->sum('jumlah_peserta');
        $totalAnggaran = (int) (clone $baseQuery)->sum('anggaran');

        // Admin bisa lihat semua daerah, user biasa hanya daerah mereka
        if ($user->is_main_admin) {
            $daerahs = Daerah::orderBy('nama')->get();
        } else {
            $daerahs = Daerah::where('id', $user->daerah_id)->get();
        }

        if ($request->ajax()) {
            return view('laporan.partials.kegiatan_list', compact('kegiatans', 'bulan', 'daerahId'));
        }

        return view('laporan.kegiatan', compact('bulan', 'kegiatans', 'totalPeserta', 'totalAnggaran', 'daerahs', 'daerahId'));
    }
}

