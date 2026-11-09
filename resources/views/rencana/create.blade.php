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
                    ✏️ {{ __('Buat Rencana Kegiatan') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Isi detail rencana kegiatan yang akan dilaksanakan</p>
            </div>
            <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">{{ $bulanLabel ?? 'Bulan Berjalan' }}</span>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Form Card -->
            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm hover:shadow-md transition">
                <form method="POST" action="{{ route('rencana.store') }}" class="space-y-8">
                    @csrf

                    <!-- Row 1: Tema & Bidang -->
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                        <!-- Tema Utama -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                📌 Tema Utama <span class="text-red-500">*</span>
                            </label>
                            <select name="tema" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('tema') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                <option value="" disabled {{ old('tema') ? '' : 'selected' }}>-- Pilih tema --</option>
                                <option value="kaderisasi" {{ old('tema') === 'kaderisasi' ? 'selected' : '' }}>🎓 Kaderisasi</option>
                                <option value="strukturisasi" {{ old('tema') === 'strukturisasi' ? 'selected' : '' }}>🏢 Strukturisasi</option>
                                <option value="citra partai" {{ old('tema') === 'citra partai' ? 'selected' : '' }}>⭐ Citra Partai</option>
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
                            <input type="text" name="bidang" value="{{ old('bidang') }}" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('bidang') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="Contoh : BKAP, Bipeka, BPPM (bisa pilih lebih dari 1 bidang)" />
                            @error('bidang')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 2: Tanggal & Waktu Mulai & Selesai -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Mulai -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">📆 Tanggal & Waktu Mulai <span class="text-red-500">*</span></label>
                            <input type="text" id="datetime_mulai" placeholder="Pilih tanggal dan waktu" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('tanggal_mulai') || $errors->has('waktu_mulai') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition cursor-pointer" />
                            <input type="hidden" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}" />
                            <input type="hidden" name="waktu_mulai" id="waktu_mulai" value="{{ old('waktu_mulai') }}" />
                            @error('tanggal_mulai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @error('waktu_mulai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Selesai -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">⌛ Tanggal & Waktu Selesai <span class="text-red-500">*</span></label>
                            <input type="text" id="datetime_selesai" placeholder="Pilih tanggal dan waktu" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('tanggal_selesai') || $errors->has('waktu_selesai') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition cursor-pointer" />
                            <input type="hidden" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}" />
                            <input type="hidden" name="waktu_selesai" id="waktu_selesai" value="{{ old('waktu_selesai') }}" />
                            @error('tanggal_selesai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @error('waktu_selesai')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 3: Nama Kegiatan, Pelaksana, Peserta -->
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                        <!-- Nama Kegiatan -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                🎯 Nama Kegiatan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('nama_kegiatan') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="contoh : Training Affiliate Tiktok" />
                            @error('nama_kegiatan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pelaksana -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                👤 Pelaksana <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="pelaksana" value="{{ old('pelaksana') }}" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('pelaksana') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="Nama pelaksana" />
                            @error('pelaksana')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        
                    </div>

                    <!-- Row 4: Anggaran -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><!-- Jumlah Peserta -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                👥 Peserta <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="jumlah_peserta" value="{{ old('jumlah_peserta', 0) }}" min="0" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('jumlah_peserta') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="0" />
                            @error('jumlah_peserta')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div></div>
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">
                                💰 Anggaran (Rp) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="anggaran_display" required
                                class="w-full px-4 py-2.5 rounded-lg border-2 {{ $errors->has('anggaran') ? 'border-red-500' : 'border-gray-300' }} focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                placeholder="0" />
                            <input type="hidden" name="anggaran" id="anggaran" value="{{ old('anggaran', 0) }}" />
                            @error('anggaran')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 4: Keterangan -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">
                            📌 Keterangan (Opsional)
                        </label>
                        <textarea name="keterangan" rows="3"
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm"
                            placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <button type="submit"
                            class="px-8 py-2.5 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:shadow-lg transition font-semibold">
                            ✓ Simpan
                        </button>
                    </div>
                </form>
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
