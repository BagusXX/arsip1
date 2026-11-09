<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        input[data-input] {
            display: none !important;
        }
        .flatpickr-input[readonly] {
            background-color: white !important;
            cursor: pointer !important;
            border: 2px solid rgb(209, 213, 219) !important;
            border-radius: 0.5rem !important;
            padding: 0.625rem 1rem !important;
        }
        .flatpickr-input[readonly]:focus {
            border-color: rgb(59, 130, 246) !important;
            outline: none !important;
            box-shadow: 0 0 0 2px rgba(191, 219, 254, 0.5) !important;
        }
        .has-error .flatpickr-input[readonly] {
            border-color: rgb(239, 68, 68) !important;
        }
    </style>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    ✏️ {{ __('Edit Realisasi Kegiatan') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Perbarui detail realisasi kegiatan</p>
            </div>
            <span class="px-4 py-2 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $kegiatan->bulan)->locale('id')->translatedFormat('F Y') }}</span>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Form Card -->
            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm hover:shadow-md transition">
                <form method="POST" action="{{ route('monitoring.kegiatan.update', $kegiatan) }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <!-- Row 1: Tema & Bidang -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Tema Utama -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                📌 Tema Utama <span class="text-red-500">*</span>
                            </label>
                            <select name="tema" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('tema') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                <option value="" disabled>-- Pilih tema --</option>
                                <option value="kaderisasi" {{ $kegiatan->tema === 'kaderisasi' ? 'selected' : '' }}>🎓 Kaderisasi</option>
                                <option value="strukturisasi" {{ $kegiatan->tema === 'strukturisasi' ? 'selected' : '' }}>🏢 Strukturisasi</option>
                                <option value="citra partai" {{ $kegiatan->tema === 'citra partai' ? 'selected' : '' }}>⭐ Citra Partai</option>
                            </select>
                            @error('tema')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bidang -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                🏛️ Bidang <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="bidang" value="{{ old('bidang', $kegiatan->bidang) }}" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('bidang') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="Contoh: BKAP, Bipeka, BPPM" />
                            @error('bidang')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 2: Tanggal & Waktu Mulai & Selesai -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Mulai -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Tanggal & Waktu Mulai <span class="text-red-500">*</span></label>
                            <input type="text" id="datetime_mulai" placeholder="Pilih tanggal dan waktu" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('tanggal_mulai') || $errors->has('waktu_mulai') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition cursor-pointer" />
                            <input type="hidden" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai) }}" />
                            <input type="hidden" name="waktu_mulai" id="waktu_mulai" value="{{ old('waktu_mulai', $kegiatan->waktu_mulai?->format('H:i') ?? '') }}" />
                            @error('tanggal_mulai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @error('waktu_mulai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Selesai -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Tanggal & Waktu Selesai <span class="text-red-500">*</span></label>
                            <input type="text" id="datetime_selesai" placeholder="Pilih tanggal dan waktu" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('tanggal_selesai') || $errors->has('waktu_selesai') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition cursor-pointer" />
                            <input type="hidden" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai) }}" />
                            <input type="hidden" name="waktu_selesai" id="waktu_selesai" value="{{ old('waktu_selesai', $kegiatan->waktu_selesai?->format('H:i') ?? '') }}" />
                            @error('tanggal_selesai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @error('waktu_selesai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 3: Nama Kegiatan, Pelaksana, Peserta -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Nama Kegiatan -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                🎯 Nama Kegiatan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('nama_kegiatan') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="Nama kegiatan" />
                            @error('nama_kegiatan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pelaksana -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                👤 Pelaksana <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="pelaksana" value="{{ old('pelaksana', $kegiatan->pelaksana) }}" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('pelaksana') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="Nama pelaksana" />
                            @error('pelaksana')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah Peserta -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                👥 Peserta <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="jumlah_peserta" value="{{ old('jumlah_peserta', $kegiatan->jumlah_peserta) }}" min="0" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('jumlah_peserta') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="0" />
                            @error('jumlah_peserta')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 4: Anggaran -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div></div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                💰 Anggaran (Rp) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="anggaran" value="{{ old('anggaran', $kegiatan->anggaran) }}" min="0" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('anggaran') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="0" />
                            @error('anggaran')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 5: Keterangan -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">
                            📌 Keterangan (Opsional)
                        </label>
                        <textarea name="keterangan" rows="3"
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm"
                            placeholder="Catatan tambahan...">{{ old('keterangan', $kegiatan->keterangan) }}</textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <a href="{{ route('monitoring.kegiatan', ['bulan' => $kegiatan->bulan]) }}"
                            class="px-6 py-2.5 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium">
                            ← Batal
                        </a>
                        <button type="submit"
                            class="px-8 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:shadow-lg transition font-semibold">
                            <svg class="inline-block w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                            💾 Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Info Section -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm">
                <h4 class="font-semibold text-blue-900 mb-2">ℹ️ Informasi</h4>
                <ul class="space-y-1 text-blue-800 text-xs list-disc list-inside">
                    <li>Anda dapat mengedit data realisasi kegiatan yang masih dalam fase realisasi</li>
                    <li>Perubahan akan tersimpan dan langsung terlihat di halaman realisasi</li>
                    <li>Foto kegiatan dapat diubah dari halaman realisasi kegiatan</li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Get current values from hidden inputs
        const currentMulai = document.getElementById('tanggal_mulai').value || null;
        const currentSelesai = document.getElementById('tanggal_selesai').value || null;
        const currentWaktuMulai = document.getElementById('waktu_mulai').value || null;
        const currentWaktuSelesai = document.getElementById('waktu_selesai').value || null;

        // Build initial date strings for flatpickr
        let initialMulai = null;
        if (currentMulai) {
            const [year, month, day] = currentMulai.split('-');
            const hourMin = currentWaktuMulai ? currentWaktuMulai.split(':') : ['00', '00'];
            initialMulai = new Date(year, month - 1, day, hourMin[0], hourMin[1]);
        }

        let initialSelesai = null;
        if (currentSelesai) {
            const [year, month, day] = currentSelesai.split('-');
            const hourMin = currentWaktuSelesai ? currentWaktuSelesai.split(':') : ['00', '00'];
            initialSelesai = new Date(year, month - 1, day, hourMin[0], hourMin[1]);
        }

        // Initialize datetime pickers
        flatpickr('#datetime_mulai', {
            mode: 'single',
            enableTime: true,
            dateFormat: 'Y-m-d H:i',
            altInput: true,
            altFormat: 'd/m/Y H:i',
            locale: 'id',
            minDate: 'today',
            time_24hr: true,
            minuteIncrement: 15,
            defaultDate: initialMulai,
            onChange: function(selectedDates) {
                if (selectedDates.length > 0) {
                    const date = selectedDates[0];
                    document.getElementById('tanggal_mulai').value = date.toISOString().split('T')[0];
                    document.getElementById('waktu_mulai').value = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2, '0');
                }
            }
        });

        flatpickr('#datetime_selesai', {
            mode: 'single',
            enableTime: true,
            dateFormat: 'Y-m-d H:i',
            altInput: true,
            altFormat: 'd/m/Y H:i',
            locale: 'id',
            minDate: 'today',
            time_24hr: true,
            minuteIncrement: 15,
            defaultDate: initialSelesai,
            onChange: function(selectedDates) {
                if (selectedDates.length > 0) {
                    const date = selectedDates[0];
                    document.getElementById('tanggal_selesai').value = date.toISOString().split('T')[0];
                    document.getElementById('waktu_selesai').value = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2, '0');
                }
            }
        });
    </script>
</x-app-layout>
