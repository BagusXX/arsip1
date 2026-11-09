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
                    ✏️ {{ __('Edit Rencana Kegiatan') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Ubah detail rencana kegiatan</p>
            </div>
            <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">{{ \Carbon\Carbon::parse($rencana->tanggal_pelaksanaan)->locale('id')->format('M Y') }}</span>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Form Card -->
            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm hover:shadow-md transition">
                <form method="POST" action="{{ route('rencana.update', $rencana) }}" class="space-y-8">
                    @csrf
                    @method('PATCH')

                    <!-- Tema Utama & Bidang -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Tema Utama -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                📌 Tema Utama <span class="text-red-500">*</span>
                            </label>
                            <select name="tema" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('tema') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                <option value="" disabled>-- Pilih tema --</option>
                                <option value="kaderisasi" {{ $rencana->tema === 'kaderisasi' ? 'selected' : '' }}>🎓 Kaderisasi</option>
                                <option value="strukturisasi" {{ $rencana->tema === 'strukturisasi' ? 'selected' : '' }}>🏢 Strukturisasi</option>
                                <option value="citra partai" {{ $rencana->tema === 'citra partai' ? 'selected' : '' }}>⭐ Citra Partai</option>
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
                            <input type="text" name="bidang" value="{{ $rencana->bidang }}" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('bidang') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="Contoh: Bidang Organisasi" />
                            @error('bidang')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Tanggal & Waktu Pelaksanaan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Mulai -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Tanggal & Waktu Mulai <span class="text-red-500">*</span></label>
                            <input type="text" id="datetime_mulai" placeholder="Pilih tanggal dan waktu" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('tanggal_mulai') || $errors->has('waktu_mulai') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition cursor-pointer" />
                            <input type="hidden" name="tanggal_mulai" id="tanggal_mulai" value="{{ $rencana->tanggal_mulai }}" />
                            <input type="hidden" name="waktu_mulai" id="waktu_mulai" value="{{ $rencana->waktu_mulai }}" />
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
                            <input type="hidden" name="tanggal_selesai" id="tanggal_selesai" value="{{ $rencana->tanggal_selesai }}" />
                            <input type="hidden" name="waktu_selesai" id="waktu_selesai" value="{{ $rencana->waktu_selesai }}" />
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
                            <input type="text" name="nama_kegiatan" value="{{ $rencana->nama_kegiatan }}" required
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
                            <input type="text" name="pelaksana" value="{{ $rencana->pelaksana }}" required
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
                            <input type="number" name="jumlah_peserta" value="{{ $rencana->jumlah_peserta }}" min="0" required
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
                            <input type="text" id="anggaran_display" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('anggaran') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="0" />
                            <input type="hidden" name="anggaran" id="anggaran" value="{{ $rencana->anggaran }}" />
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
                            placeholder="Catatan tambahan...">{{ $rencana->keterangan }}</textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <a href="{{ route('rencana.index') }}"
                            class="px-6 py-2.5 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium">
                            ← Batal
                        </a>
                        <button type="submit"
                            class="px-8 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:shadow-lg transition font-semibold">
                            ✓ Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Info Section -->
            <div class="mt-8 bg-info-50 border border-info-200 rounded-lg p-4 text-sm">
                <h4 class="font-semibold text-info-900 mb-2">ℹ️ Info Penting</h4>
                <ul class="space-y-1 text-info-800 text-xs list-disc list-inside">
                    <li>Anda hanya bisa mengedit rencana yang belum ditandai ✓</li>
                    <li>Setelah ditandai ✓, rencana tidak bisa diubah lagi</li>
                    <li>Pastikan semua data terisi dengan benar sebelum menyimpan</li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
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
            defaultValue: '{{ $rencana->tanggal_mulai }} {{ $rencana->waktu_mulai }}',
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
            defaultValue: '{{ $rencana->tanggal_selesai }} {{ $rencana->waktu_selesai }}',
            onChange: function(selectedDates) {
                if (selectedDates.length > 0) {
                    const date = selectedDates[0];
                    document.getElementById('tanggal_selesai').value = date.toISOString().split('T')[0];
                    document.getElementById('waktu_selesai').value = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2, '0');
                }
            }
        });

        // Format Rupiah Function
        function formatRupiah(value) {
            const numValue = value.replace(/\D/g, '');
            return numValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        // Handle anggaran display with rupiah formatting
        document.addEventListener('DOMContentLoaded', function() {
            const anggaran_display = document.getElementById('anggaran_display');
            const anggaran_hidden = document.getElementById('anggaran');
            
            if (anggaran_display && anggaran_hidden) {
                // Set initial value if exists
                if (anggaran_hidden.value) {
                    anggaran_display.value = formatRupiah(anggaran_hidden.value.toString());
                }

                anggaran_display.addEventListener('input', function() {
                    const numValue = this.value.replace(/\D/g, '');
                    anggaran_hidden.value = numValue;
                    this.value = formatRupiah(numValue);
                });
            }
        });
    </script>
</x-app-layout>
