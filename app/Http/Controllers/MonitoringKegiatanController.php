<?php

namespace App\Http\Controllers;

use App\Http\Requests\KegiatanStoreRequest;
use App\Models\Kegiatan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class MonitoringKegiatanController extends Controller
{
    /**
     * Tampilkan kegiatan dalam fase realisasi (setelah rencana ditandai ✓)
     */
    public function index(Request $request): View
    {
        $bulan = $request->query('bulan');
        if (!is_string($bulan) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = Carbon::now()->format('Y-m');
        }

        // Tampilkan hanya kegiatan dengan status 'realisasi' yang BELUM ditandai terealisasi
        $kegiatans = Kegiatan::query()
            ->where('bulan', $bulan)
            ->where('status', 'realisasi')
            ->where('is_realized', false)
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // compute readable bulan label
        try {
            $bulanLabel = Carbon::createFromFormat('Y-m', $bulan)
                ->locale('id')
                ->translatedFormat('F Y');
        } catch (\Throwable $e) {
            $bulanLabel = $bulan;
        }

        return view('monitoring.kegiatan', compact('bulan', 'bulanLabel', 'kegiatans'));
    }

    /**
     * Tandai kegiatan sebagai sudah terealisasi (set is_realized = true, tetap di realisasi)
     */
    public function markAsRealized(Kegiatan $kegiatan, Request $request)
    {
        // Pastikan user hanya bisa mengubah miliknya sendiri
        if ($kegiatan->user_id !== $request->user()->id) {
            $response = ['success' => false, 'message' => 'Anda tidak memiliki akses ke kegiatan ini.'];
            return $request->expectsJson() ? response()->json($response) : redirect()->back()->with('error', $response['message']);
        }

        // Pastikan status masih realisasi
        if ($kegiatan->status !== 'realisasi') {
            $response = ['success' => false, 'message' => 'Kegiatan ini sudah diproses atau belum dalam fase realisasi.'];
            return $request->expectsJson() ? response()->json($response) : redirect()->back()->with('warning', $response['message']);
        }

        // Update hanya is_realized dan realized_at, TIDAK mengubah status
        $kegiatan->update([
            'is_realized' => true,
            'realized_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Kegiatan ditandai terealisasi']);
        }

        return redirect()->route('laporan.kegiatan', ['bulan' => $kegiatan->bulan])
            ->with('success', '✓ Kegiatan ditandai terealisasi! Sekarang Anda dapat upload foto di Laporan Kegiatan.');
    }

    /**
     * Upload foto untuk kegiatan (maksimal 5 foto) - bisa sebelum atau sesudah ditandai terealisasi
     */
    public function uploadPhoto(Kegiatan $kegiatan, Request $request)
    {
        try {
            // Pastikan user hanya bisa upload foto miliknya sendiri
            if ($kegiatan->user_id !== $request->user()->id) {
                $response = ['success' => false, 'message' => 'Anda tidak memiliki akses ke kegiatan ini.'];
                return response()->json($response, 403);
            }

            // Check current photo count
            $currentPhotoCount = $kegiatan->photos()->count();
            $maxPhotos = 5;
            $remainingSlots = $maxPhotos - $currentPhotoCount;

            // If already at max, reject upload
            if ($remainingSlots <= 0) {
                $response = ['success' => false, 'message' => "Kegiatan ini sudah mencapai batas maksimal 5 foto."];
                return response()->json($response, 422);
            }

            $request->validate([
                'fotos' => 'required|array|min:1|max:' . $remainingSlots,
                'fotos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // max 5MB per file
            ], [
                'fotos.max' => 'Anda hanya bisa menambahkan ' . $remainingSlots . ' foto lagi (maksimal 5 foto per kegiatan).',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Format validation errors as readable string
            $errorMessages = [];
            foreach ($e->errors() as $field => $messages) {
                $errorMessages[] = implode(', ', $messages);
            }
            return response()->json(['success' => false, 'message' => implode('; ', $errorMessages)], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }

        try {
            $files = $request->file('fotos') ?? [];
            $uploadedCount = 0;
            $errors = [];

            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    // Stop if we've reached the limit
                    if ($uploadedCount >= $remainingSlots) {
                        $errors[] = $file->getClientOriginalName() . ': Batas maksimal ' . $maxPhotos . ' foto telah tercapai.';
                        continue;
                    }

                    try {
                        // Store file to storage/app/public/kegiatan
                        $fotoPath = $file->store('kegiatan', 'public');
                        // Ensure forward slashes for the path (fixes Windows paths)
                        $fotoPath = str_replace('\\', '/', $fotoPath);
                        
                        // Save to kegiatan_photos table
                        $kegiatan->photos()->create([
                            'foto_path' => $fotoPath,
                        ]);
                        
                        $uploadedCount++;
                    } catch (\Throwable $e) {
                        $errors[] = $file->getClientOriginalName() . ': ' . $e->getMessage();
                    }
                }
            }

            if ($uploadedCount === 0 && count($errors) > 0) {
                return response()->json(['success' => false, 'message' => implode(', ', $errors)], 422);
            }
            return response()->json([
                'success' => true,
                'message' => $uploadedCount === 1 ? 'Foto berhasil diunggah.' : "{$uploadedCount} foto berhasil diunggah.",
                'count' => $uploadedCount,
                'totalPhotos' => $currentPhotoCount + $uploadedCount,
                'maxPhotos' => $maxPhotos
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error saat upload: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Hapus foto kegiatan
     */
    public function deletePhoto(Kegiatan $kegiatan, $photo, Request $request)
    {
        try {
            // Get the photo
            $photoModel = \App\Models\KegiatanPhoto::where('id', $photo)
                ->where('kegiatan_id', $kegiatan->id)
                ->firstOrFail();

            // Pastikan user hanya bisa menghapus miliknya sendiri
            if ($kegiatan->user_id !== $request->user()->id) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses ke foto ini.'], 403);
            }

            // Delete file dari storage jika ada
            if ($photoModel->foto_path && Storage::disk('public')->exists($photoModel->foto_path)) {
                Storage::disk('public')->delete($photoModel->foto_path);
            }

            $photoModel->delete();

            return response()->json(['success' => true, 'message' => 'Foto berhasil dihapus.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Foto tidak ditemukan.'], 404);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error saat menghapus foto: ' . $e->getMessage()], 500);
        }
    }

    public function store(KegiatanStoreRequest $request): RedirectResponse
    {
        $rows = $request->validated('kegiatan');
        $userId = $request->user()->id;
        $files = $request->file('kegiatan_foto') ?? [];

        $savedCount = 0;
        $firstBulan = null;

        foreach ($rows as $index => $row) {
            // Pastikan tanggal lengkap (input date => YYYY-MM-DD)
            try {
                $dt = Carbon::createFromFormat('Y-m-d', $row['tanggal_pelaksanaan']);
                // gunakan format Y-m untuk kolom bulan
                $bulanForRow = $dt->format('Y-m');
            } catch (\Throwable $e) {
                // fallback jika input tidak valid (seharusnya divalidasi oleh Request)
                $bulanForRow = Carbon::now()->format('Y-m');
            }

            if ($firstBulan === null) {
                $firstBulan = $bulanForRow;
            }

            // Create kegiatan
            $kegiatan = Kegiatan::create([
                'bulan' => $bulanForRow,
                'user_id' => $userId,
                'tema' => $row['tema'],
                'bidang' => $row['bidang'],
                'tanggal_pelaksanaan' => $row['tanggal_pelaksanaan'],
                'nama_kegiatan' => $row['nama_kegiatan'],
                'pelaksana' => $row['pelaksana'],
                'jumlah_peserta' => (int) ($row['jumlah_peserta'] ?? 0),
                'anggaran' => (int) ($row['anggaran'] ?? 0),
                'keterangan' => $row['keterangan'] ?? null,
            ]);

            // Handle multiple file uploads for this kegiatan
            if (isset($files[$index]) && is_array($files[$index])) {
                foreach ($files[$index] as $file) {
                    if ($file && $file->isValid()) {
                        // Store file to storage/app/public/kegiatan
                        $fotoPath = $file->store('kegiatan', 'public');
                        // Ensure forward slashes for the path (fixes Windows paths)
                        $fotoPath = str_replace('\\', '/', $fotoPath);
                        
                        // Save to kegiatan_photos table
                        $kegiatan->photos()->create([
                            'foto_path' => $fotoPath,
                        ]);
                    }
                }
            }

            $savedCount++;
        }

        $n = $savedCount;
        $msg = $n === 1
            ? 'Kegiatan berhasil disimpan dan sudah masuk ke laporan.'
            : "{$n} kegiatan berhasil disimpan dan sudah masuk ke laporan.";

        // Redirect ke laporan untuk bulan dari baris pertama yang disimpan
        $redirectBulan = $firstBulan ?? Carbon::now()->format('Y-m');

        return redirect()
            ->route('laporan.kegiatan', ['bulan' => $redirectBulan])
            ->with('success', $msg);
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $bulan = $kegiatan->bulan;
        
        // Delete associated photos if exist
        if ($kegiatan->photos && $kegiatan->photos->count() > 0) {
            foreach ($kegiatan->photos as $photo) {
                if ($photo->foto_path && Storage::disk('public')->exists($photo->foto_path)) {
                    Storage::disk('public')->delete($photo->foto_path);
                }
                $photo->delete();
            }
        }
        
        $kegiatan->delete();

        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus.');
    }

    /**
     * Get kegiatan data as JSON untuk edit modal
     */
    public function getData(Kegiatan $kegiatan)
    {
        // Pastikan user hanya bisa akses miliknya sendiri
        if ($kegiatan->user_id !== request()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        return response()->json([
            'id' => $kegiatan->id,
            'tema' => $kegiatan->tema,
            'bidang' => $kegiatan->bidang,
            'nama_kegiatan' => $kegiatan->nama_kegiatan,
            'pelaksana' => $kegiatan->pelaksana,
            'tanggal_mulai' => $kegiatan->tanggal_mulai ? $kegiatan->tanggal_mulai->format('Y-m-d') : null,
            'waktu_mulai' => $kegiatan->waktu_mulai ?? '00:00',
            'tanggal_selesai' => $kegiatan->tanggal_selesai ? $kegiatan->tanggal_selesai->format('Y-m-d') : null,
            'waktu_selesai' => $kegiatan->waktu_selesai ?? '00:00',
            'jumlah_peserta' => $kegiatan->jumlah_peserta,
            'anggaran' => $kegiatan->anggaran,
            'keterangan' => $kegiatan->keterangan,
        ]);
    }

    /**
     * Get kegiatan photos sebagai JSON
     */
    public function getPhotos(Kegiatan $kegiatan)
    {
        // Pastikan user hanya bisa akses miliknya sendiri
        if ($kegiatan->user_id !== request()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak'], 403);
        }

        $photos = $kegiatan->photos()->get(['id', 'foto_path'])->map(function ($photo) {
            return [
                'id' => $photo->id,
                'foto_path' => $photo->foto_path
            ];
        });

        return response()->json([
            'success' => true,
            'photos' => $photos
        ]);
    }

    /**
     * Tampilkan form edit realisasi kegiatan
     */
    public function edit(Kegiatan $kegiatan): View
    {
        // Pastikan user hanya bisa edit miliknya sendiri
        if ($kegiatan->user_id !== request()->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke kegiatan ini.');
        }

        // Hanya bisa edit kegiatan yang sudah di-mark sebagai realisasi
        if ($kegiatan->status !== 'realisasi') {
            abort(403, 'Hanya kegiatan yang dalam fase realisasi yang bisa diedit.');
        }

        return view('monitoring.edit', compact('kegiatan'));
    }

    /**
     * Update realisasi kegiatan
     */
    public function update(Kegiatan $kegiatan, Request $request)
    {
        // Pastikan user hanya bisa update miliknya sendiri
        if ($kegiatan->user_id !== $request->user()->id) {
            $response = ['success' => false, 'message' => 'Anda tidak memiliki akses ke kegiatan ini.'];
            return $request->expectsJson() ? response()->json($response, 403) : redirect()->back()->with('error', $response['message']);
        }

        // Hanya bisa update kegiatan yang sudah di-mark sebagai realisasi
        if ($kegiatan->status !== 'realisasi') {
            $response = ['success' => false, 'message' => 'Hanya kegiatan yang dalam fase realisasi yang bisa diedit.'];
            return $request->expectsJson() ? response()->json($response, 403) : redirect()->back()->with('error', $response['message']);
        }

        // Validate fields
        $validated = $request->validate([
            'tema' => 'required|string',
            'bidang' => 'required|string',
            'nama_kegiatan' => 'required|string',
            'pelaksana' => 'required|string',
            'tanggal_mulai' => 'required|date_format:Y-m-d',
            'waktu_mulai' => 'required|date_format:H:i',
            'tanggal_selesai' => 'required|date_format:Y-m-d',
            'waktu_selesai' => 'required|date_format:H:i',
            'jumlah_peserta' => 'required|integer|min:0',
            'anggaran' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        // Update all fields
        $kegiatan->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Perubahan berhasil disimpan!'
            ]);
        }

        return redirect()->route('monitoring.kegiatan', ['bulan' => $kegiatan->bulan])
            ->with('success', '✓ Data kegiatan berhasil diperbarui!');
    }
}
