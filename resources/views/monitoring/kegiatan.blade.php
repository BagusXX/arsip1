<x-app-layout>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        
        /* Animasi untuk confirm modal */
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.85);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .animate-bounce-in {
            animation: bounceIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
    </style>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <h2 class="font-bold text-xl sm:text-2xl text-gray-900 leading-tight break-words">
                    🚀 {{ __('Realisasi Kegiatan') }}
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Tindaklanjuti rencana kegiatan yang sudah ditandai ✓</p>
            </div>
            <span class="px-3 py-1.5 sm:px-4 sm:py-2 bg-orange-100 text-orange-700 rounded-full text-xs font-semibold whitespace-nowrap">{{ $bulanLabel ?? 'Bulan Berjalan' }}</span>
        </div>
    </x-slot>

    <div class="py-4 sm:py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-8 space-y-4 sm:space-y-6">
            @if (session('success'))
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 rounded-lg p-3 sm:p-4 shadow-sm animate-pulse">
                    <div class="flex items-start sm:items-center gap-2 sm:gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5 sm:mt-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="text-sm sm:text-base">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('warning'))
                <div class="bg-gradient-to-r from-yellow-50 to-amber-50 border-l-4 border-yellow-500 text-yellow-800 rounded-lg p-3 sm:p-4 shadow-sm">
                    <div class="flex items-start sm:items-center gap-2 sm:gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5 sm:mt-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span class="text-sm sm:text-base">{{ session('warning') }}</span>
                    </div>
                </div>
            @endif

            <!-- Filter & Action Header -->
            <div class="bg-white border border-gray-200 rounded-lg sm:rounded-xl p-4 sm:p-6 shadow-sm hover:shadow-md transition">
                <div class="flex flex-col gap-4">
                    <div>
                        <h3 class="font-bold text-base sm:text-lg text-gray-800 mb-1 flex items-center gap-2">
                            <span class="text-xl sm:text-2xl">🔍</span> <span>Filter Bulan</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-gray-600">Lihat kegiatan yang sudah ditandai untuk direalisasikan.</p>
                    </div>

                    <form method="GET" action="{{ route('monitoring.kegiatan') }}" class="flex flex-col gap-3">
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">📅 Bulan</label>
                            <input type="month" name="bulan" value="{{ $bulan }}"
                                class="w-full px-3 sm:px-4 py-2.5 border-2 border-gray-300 rounded-lg focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none transition text-sm sm:text-base" />
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                            <button type="submit"
                                class="w-full sm:flex-1 px-4 py-2.5 sm:py-3 bg-gradient-to-r from-orange-600 to-orange-700 text-white rounded-lg hover:shadow-lg font-semibold text-sm sm:text-base transition">
                                🔎 Tampilkan
                            </button>

                            <a href="{{ route('rencana.index') }}"
                                class="w-full sm:flex-1 px-4 py-2.5 sm:py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:shadow-lg font-semibold text-sm sm:text-base transition text-center">
                                ← Kembali ke Rencana
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kegiatan List untuk Realisasi -->
            @if ($kegiatans->count() > 0)
                <div class="space-y-3 sm:space-y-4">
                    @foreach ($kegiatans as $kegiatan)
                        <div class="bg-white border-2 {{ $kegiatan->is_realized ? 'border-green-200 bg-green-50' : 'border-orange-200' }} rounded-lg sm:rounded-xl p-3 sm:p-4 shadow-sm hover:shadow-md transition">
                            <div class="flex flex-col gap-3 sm:gap-4">
                                <!-- Content -->
                                <div class="min-w-0">
                                    <!-- Header dengan Status Badge -->
                                    <div class="flex flex-col gap-2">
                                        <div class="flex items-start justify-between flex-wrap">
                                            <div class="space-y-2">
                                                <h3 class="font-bold text-base sm:text-lg text-gray-900 flex-1 min-w-0 break-words">{{ $kegiatan->nama_kegiatan }}</h3>
                                                <div class="flex items-center sm:gap-3">
                                                    <div class="mr-12 bg-gray-100 rounded-lg p-2.5 sm:p-3">
                                                        <span class="text-xs font-semibold text-gray-600 block">📌 Tema</span>
                                                        <span class="text-gray-900 font-bold text-sm break-words">{{ $kegiatan->tema }}</span>
                                                    </div>
                                                    <div class="bg-gray-100 rounded-lg p-2.5 sm:p-3">
                                                        <span class="text-xs font-semibold text-gray-600 block">📅 Tanggal & Waktu</span>
                                                        <span class="text-gray-900 font-bold text-sm">
                                                            {{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->locale('id')->format('d M') }}
                                                            @if($kegiatan->waktu_mulai)
                                                                @php
                                                                    $waktuMulai = $kegiatan->waktu_mulai;
                                                                    if (strlen($waktuMulai) === 5) {
                                                                        echo \Carbon\Carbon::createFromFormat('H:i', $waktuMulai)->format('H:i');
                                                                    } else {
                                                                        echo \Carbon\Carbon::createFromFormat('H:i:s', $waktuMulai)->format('H:i');
                                                                    }
                                                                @endphp
                                                                WIB
                                                            @endif
                                                            <span class="text-gray-600">-</span>
                                                            {{ \Carbon\Carbon::parse($kegiatan->tanggal_selesai)->locale('id')->format('d M Y') }}
                                                            @if($kegiatan->waktu_selesai)
                                                                @php
                                                                    $waktuSelesai = $kegiatan->waktu_selesai;
                                                                    if (strlen($waktuSelesai) === 5) {
                                                                        echo \Carbon\Carbon::createFromFormat('H:i', $waktuSelesai)->format('H:i');
                                                                    } else {
                                                                        echo \Carbon\Carbon::createFromFormat('H:i:s', $waktuSelesai)->format('H:i');
                                                                    }
                                                                @endphp
                                                                WIB
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="flex flex-col gap-2">
                                                <!-- Tombol Edit -->
                                                <button type="button"
                                                    class="w-fit ml-auto px-2 sm:px-3 py-1.5 sm:py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:shadow-lg font-semibold text-xs sm:text-sm transition flex items-center justify-center gap-1 min-h-8"
                                                    onclick="openEditModal({{ $kegiatan->id }})">
                                                    <svg class="w-3 sm:w-4 h-3 sm:h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                                    <span>Edit</span>
                                                </button>
                                            </div>
                                            @if($kegiatan->is_realized)
                                                <span class="inline-flex items-center px-2 sm:px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 whitespace-nowrap flex-shrink-0">
                                                    ✓ Terealisasi
                                                </span>
                                            @else
                                                
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Tema & Tanggal Waktu Info -->
                                    {{-- <div class="flex items-center sm:gap-3 mb-3">
                                        <div class="mr-12 bg-gray-100 rounded-lg p-2.5 sm:p-3">
                                            <span class="text-xs font-semibold text-gray-600 block">📌 Tema</span>
                                            <span class="text-gray-900 font-bold text-sm break-words">{{ $kegiatan->tema }}</span>
                                        </div>
                                        <div class="bg-gray-100 rounded-lg p-2.5 sm:p-3">
                                            <span class="text-xs font-semibold text-gray-600 block">📅 Tanggal & Waktu</span>
                                            <span class="text-gray-900 font-bold text-sm">
                                                {{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->locale('id')->format('d M') }}
                                                @if($kegiatan->waktu_mulai)
                                                    {{ \Carbon\Carbon::parse($kegiatan->waktu_mulai, 'HH:mm:00')->format('H:i') }} WIB
                                                @endif
                                                <span class="text-gray-600">-</span>
                                                {{ \Carbon\Carbon::parse($kegiatan->tanggal_selesai)->locale('id')->format('d M Y') }}
                                                @if($kegiatan->waktu_selesai)
                                                    {{ \Carbon\Carbon::parse($kegiatan->waktu_selesai, 'HH:mm:00')->format('H:i') }} WIB
                                                @endif
                                            </span>
                                        </div>
                                    </div> --}}

                                    <!-- Rentang Tanggal & Waktu & Keterangan -->
                                    @if($kegiatan->is_realized && $kegiatan->realized_at)
                                        <div class="bg-green-50 border-l-4 border-green-400 p-3 sm:p-4 rounded-r-lg mb-3">
                                            <p class="text-xs font-semibold text-green-700 mb-2">📅 Rentang Pelaksanaan:</p>
                                            <p class="text-xs sm:text-sm text-green-900 leading-relaxed font-bold break-words">
                                                {{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->locale('id')->format('d M Y') }}
                                                @if($kegiatan->waktu_mulai)
                                                    {{ \Carbon\Carbon::parse($kegiatan->waktu_mulai, 'HH:mm:00')->format('H:i') }} WIB
                                                @endif
                                                <span class="text-gray-600">-</span>
                                                {{ \Carbon\Carbon::parse($kegiatan->tanggal_selesai)->locale('id')->format('d M Y') }}
                                                @if($kegiatan->waktu_selesai)
                                                    {{ \Carbon\Carbon::parse($kegiatan->waktu_selesai, 'HH:mm:00')->format('H:i') }} WIB
                                                @endif
                                            </p>
                                        </div>
                                    @endif

                                    <!-- Isi Rencana Kegiatan -->
                                    @if($kegiatan->rencana_kegiatan)
                                        <div class="bg-blue-50 border-l-4 border-blue-400 p-3 sm:p-4 rounded-r-lg mb-3">
                                            <p class="text-xs font-semibold text-blue-700 mb-2">📝 Isi Rencana Kegiatan:</p>
                                            <p class="text-xs sm:text-sm text-blue-900 leading-relaxed break-words">{{ $kegiatan->rencana_kegiatan }}</p>
                                        </div>
                                    @endif

                                    

                                    <!-- Foto Section Hidden - Moved to Modal -->
                                </div>

                                <!-- Actions -->
                                {{-- <div class="flex flex-col gap-2">
                                    <!-- Tombol Edit -->
                                    <button type="button"
                                        class="w-fit ml-auto px-2 sm:px-3 py-1.5 sm:py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:shadow-lg font-semibold text-xs sm:text-sm transition flex items-center justify-center gap-1 min-h-8"
                                        onclick="openEditModal({{ $kegiatan->id }})">
                                        <svg class="w-3 sm:w-4 h-3 sm:h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                        <span>Edit</span>
                                    </button>
                                    <!-- Tombol Tandai Terealisasi -->
                                    <button type="button"
                                        class="w-fit ml-auto px-2 sm:px-3 py-1.5 sm:py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:shadow-lg font-semibold text-xs sm:text-sm transition flex items-center justify-center gap-1 min-h-8"
                                        onclick="markAsRealizedAndShowModal({{ $kegiatan->id }})">
                                        <svg class="w-3 sm:w-4 h-3 sm:h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        <span>Terealisasi</span>
                                    </button>
                                </div> --}}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-4 sm:mt-6">
                    {{ $kegiatans->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white border-2 border-dashed border-gray-300 rounded-lg sm:rounded-xl p-6 sm:p-12 text-center shadow-sm">
                    <div class="text-5xl sm:text-6xl mb-2 sm:mb-3">📭</div>
                    <h4 class="font-bold text-lg sm:text-xl text-gray-900 mb-2">Belum Ada Kegiatan untuk Direalisasi</h4>
                    <p class="text-xs sm:text-sm text-gray-600 mb-4 sm:mb-6 max-w-md mx-auto break-words">Belum ada kegiatan yang ditandai siap untuk direalisasikan di bulan {{ $bulanLabel }}. Mari buat rencana kegiatan terlebih dahulu.</p>
                    <div class="flex flex-col gap-2 sm:gap-3 justify-center">
                        <a href="{{ route('rencana.index', ['bulan' => $bulan]) }}"
                            class="inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:shadow-lg font-bold text-sm sm:text-base transition">
                            <svg class="w-4 sm:w-5 h-4 sm:h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L7.707 10.707a1 1 0 01-1.414-1.414l4-4z" clip-rule="evenodd"/></path></svg>
                            <span>📋 Lihat Rencana Kegiatan</span>
                        </a>
                        <a href="{{ route('rencana.index') }}"
                            class="inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 font-bold text-sm sm:text-base transition">
                            <svg class="w-4 sm:w-5 h-4 sm:h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd"/></svg>
                            <span>➕ Buat Rencana Baru</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Info Section -->
            <div class="mt-6 sm:mt-8 grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                <div class="bg-info-50 border border-info-200 rounded-lg p-3 sm:p-4 text-xs sm:text-sm">
                    <h4 class="font-semibold text-info-900 mb-2">ℹ️ Alur Proses</h4>
                    <ol class="space-y-1 text-info-800 text-xs">
                        <li class="flex items-start gap-2"><span class="font-bold flex-shrink-0">1.</span> <span>Buat rencana kegiatan</span></li>
                        <li class="flex items-start gap-2"><span class="font-bold flex-shrink-0">2.</span> <span>Tandai dengan ✓ saat siap dilaksanakan</span></li>
                        <li class="flex items-start gap-2"><span class="font-bold flex-shrink-0">3.</span> <span>📍 <strong>Anda di sini:</strong> Kegiatan muncul di halaman Realisasi</span></li>
                        <li class="flex items-start gap-2"><span class="font-bold flex-shrink-0">4.</span> <span>Tandai "Sudah Terealisasi"</span></li>
                        <li class="flex items-start gap-2"><span class="font-bold flex-shrink-0">5.</span> <span>Tambah foto bukti kegiatan (optional)</span></li>
                        <li class="flex items-start gap-2"><span class="font-bold flex-shrink-0">6.</span> <span>Kegiatan masuk ke Laporan</span></li>
                    </ol>
                </div>

                <div class="bg-warning-50 border border-warning-200 rounded-lg p-3 sm:p-4 text-xs sm:text-sm">
                    <h4 class="font-semibold text-warning-900 mb-2">⚠️ Catatan Penting</h4>
                    <ul class="space-y-1 text-warning-800 text-xs list-disc list-inside">
                        <li>Hanya kegiatan "Sedang Direalisasi" ditampilkan</li>
                        <li>Hanya <strong>Peserta</strong> & <strong>Anggaran</strong> bisa diubah</li>
                        <li>Foto optional - bisa ditambah setelah terealisasi</li>
                        <li>Setelah "✓ Terealisasi", masuk Laporan Kegiatan</li>
                        <li><strong>Maksimal 5 foto</strong> per kegiatan</li>
                        <li>Anda bisa menambah/menghapus foto kapan saja</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Modal for Mark as Realized -->
    <div id="confirmRealizedModal" class="hidden fixed inset-0 bg-black bg-opacity-60 z-[60] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 animate-bounce-in">
            <!-- Icon Header -->
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 pt-8 pb-4 text-center rounded-t-2xl border-b-2 border-green-100">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-full mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Tandai Terealisasi</h2>
            </div>

            <!-- Content -->
            <div class="px-6 py-6">
                <p class="text-gray-700 text-center text-base leading-relaxed mb-2">
                    Apakah Anda yakin ingin <strong>menyimpan perubahan</strong> dan <strong>menandai kegiatan ini sebagai terealisasi?</strong>
                </p>
                <p class="text-gray-500 text-center text-sm">
                    Data yang disimpan tidak dapat diubah lagi setelah ditandai terealisasi.
                </p>
            </div>

            <!-- Actions -->
            <div class="bg-gray-50 px-6 py-4 rounded-b-2xl flex items-center justify-center gap-3 border-t border-gray-200">
                <button type="button" onclick="closeConfirmRealizedModal()"
                    class="flex-1 px-4 py-3 text-gray-700 border-2 border-gray-300 rounded-lg hover:bg-gray-100 transition font-semibold text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    Batal
                </button>
                <button type="button" onclick="confirmRealizedAction()"
                    class="flex-1 px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:shadow-lg transition font-semibold text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    Ya, Simpan & Terealisasi
                </button>
            </div>
        </div>
    </div>

    <!-- Notification Modal -->
    <div id="notificationModal" class="hidden fixed inset-0 bg-black bg-opacity-60 z-[70] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 animate-bounce-in">
            <!-- Header -->
            <div id="notifHeader" class="bg-gradient-to-r from-blue-50 to-blue-100 px-6 pt-8 pb-4 text-center rounded-t-2xl border-b-2 border-blue-200">
                <div id="notifIcon" class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h2 id="notifTitle" class="text-2xl font-bold text-gray-900 mb-2">Notifikasi</h2>
            </div>

            <!-- Content -->
            <div class="px-6 py-6">
                <p id="notifMessage" class="text-gray-700 text-center text-base leading-relaxed whitespace-pre-wrap break-words"></p>
            </div>

            <!-- Actions -->
            <div class="bg-gray-50 px-6 py-4 rounded-b-2xl flex items-center justify-center gap-3 border-t border-gray-200">
                <button type="button" onclick="closeNotificationModal()"
                    class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:shadow-lg transition font-semibold text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    OK
                </button>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900">✏️ Edit Kegiatan</h2>
                <button type="button" onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>

            <form id="editForm" class="space-y-6 p-6">
                @csrf
                @method('PUT')
                <input type="hidden" id="editKegiatanId" name="id">

                <!-- Tema & Bidang -->
                <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">
                            📌 Tema Utama <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="tema" id="editTema" required readonly
                            value=""
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 bg-gray-100 cursor-not-allowed"
                            placeholder="Tema akan tampil di sini" />
                    </div>

                    
                </div>
                <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">
                            🏛️ Bidang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="bidang" id="editBidang" required readonly
                            value=""
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 bg-gray-100 cursor-not-allowed"
                            placeholder="Contoh: Bidang Organisasi" />
                    </div>
                </div>

                <!-- Tanggal & Waktu -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">Tanggal & Waktu Mulai <span class="text-red-500">*</span></label>
                        <input type="text" id="editDatetime_mulai" placeholder="Pilih tanggal dan waktu" required
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition cursor-pointer" />
                        <input type="hidden" name="tanggal_mulai" id="editTanggal_mulai" />
                        <input type="hidden" name="waktu_mulai" id="editWaktu_mulai" />
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">Tanggal & Waktu Selesai <span class="text-red-500">*</span></label>
                        <input type="text" id="editDatetime_selesai" placeholder="Pilih tanggal dan waktu" required
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition cursor-pointer" />
                        <input type="hidden" name="tanggal_selesai" id="editTanggal_selesai" />
                        <input type="hidden" name="waktu_selesai" id="editWaktu_selesai" />
                    </div>
                </div>

                <!-- Nama, Pelaksana, Peserta -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">
                            🎯 Nama Kegiatan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_kegiatan" id="editNama_kegiatan" required readonly
                            value=""
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition cursor-not-allowed"
                            placeholder="Nama kegiatan" />
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">
                            👤 Pelaksana <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="pelaksana" id="editPelaksana" required
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                            placeholder="Nama pelaksana" />
                    </div>

                    
                </div>

                <!-- Anggaran -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">
                            👥 Peserta <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="jumlah_peserta" id="editJumlah_peserta" min="0" required
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                            placeholder="0" />
                    </div></div>
                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-2">
                            💰 Anggaran (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="editAnggaran_display" required
                            class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                            placeholder="0" />
                        <input type="hidden" name="anggaran" id="editAnggaran" />
                    </div>
                </div>

                <!-- Keterangan -->
                <div>
                    <label class="text-sm font-semibold text-gray-700 block mb-2">
                        📌 Keterangan (Opsional)
                    </label>
                    <textarea name="keterangan" id="editKeterangan" rows="3"
                        class="w-full px-4 py-2.5 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm"
                        placeholder="Catatan tambahan..."></textarea>
                </div>

                <!-- Foto Section in Modal -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-3 gap-2">
                            <h3 class="font-semibold text-base text-gray-900">📸 Foto Kegiatan</h3>
                            <span class="text-xs sm:text-sm font-bold px-3 py-1 rounded-full bg-blue-100 text-blue-700 whitespace-nowrap">
                                <span id="editPhotoCount">0</span>/5
                            </span>
                        </div>

                        <!-- Existing Photos Display -->
                        <div id="editPhotosContainer" class="grid grid-cols-2 sm:grid-cols-3 gap-2 mb-3 hidden">
                        </div>
                        <p id="editNoPhotosMsg" class="text-xs sm:text-sm text-gray-600 italic mb-3">Belum ada foto kegiatan</p>

                        <!-- Upload Foto: Otomatis upload saat pilih file -->
                        <div id="editUploadSection">
                            <div class="space-y-2">
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <input type="file" name="fotos[]" 
                                        id="editFotoInput"
                                        accept="image/*" 
                                        multiple 
                                        class="flex-1 px-3 py-2 text-xs sm:text-sm border-2 border-gray-300 rounded-lg file:mr-2 sm:file:mr-3 file:py-1 file:px-2 file:rounded file:bg-gray-200 file:text-gray-700 file:font-semibold file:cursor-pointer transition min-h-10" />
                                </div>
                                <div class="flex items-start gap-2">
                                    <svg class="w-4 h-4 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"/></svg>
                                    <span class="text-xs text-gray-600 break-words">
                                        Format: JPG, PNG, GIF (max 5MB/file). Sisa slot: <strong id="editRemainingSlots">5</strong>/5
                                    </span>
                                </div>
                            </div>
                        </div>
                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const input = document.getElementById('editFotoInput');
                            if(input) {
                                input.addEventListener('change', function() {
                                    if (input.files.length > 0) {
                                        const kegiatanId = document.getElementById('editKegiatanId').value;
                                        if (!kegiatanId) {
                                            showNotification('Error', 'Kegiatan ID tidak ditemukan. Silakan tutup dan buka modal kembali.', 'error');
                                            return;
                                        }
                                        
                                        // Client-side validation
                                        const files = Array.from(input.files);
                                        const maxFileSize = 5 * 1024 * 1024; // 5MB in bytes
                                        const maxPhotos = 5;
                                        const remainingSlots = parseInt(document.getElementById('editRemainingSlots').textContent);
                                        
                                        // Check file sizes
                                        let oversizedFiles = [];
                                        for (let file of files) {
                                            if (file.size > maxFileSize) {
                                                oversizedFiles.push(`${file.name} (${(file.size / (1024 * 1024)).toFixed(2)} MB)`);
                                            }
                                        }
                                        
                                        if (oversizedFiles.length > 0) {
                                            showNotification('Foto Terlalu Besar', `Foto yang melebihi 5MB:\n${oversizedFiles.join('\n')}\n\nSilakan pilih foto dengan ukuran maksimal 5MB per file.`, 'error');
                                            input.value = '';
                                            return;
                                        }
                                        
                                        // Check total photos count
                                        if (files.length > remainingSlots) {
                                            showNotification('Terlalu Banyak Foto', `Anda memilih ${files.length} foto, tapi slot yang tersedia hanya ${remainingSlots}.\n\nMaksimal 5 foto per kegiatan. Silakan pilih ${remainingSlots} foto atau lebih sedikit.`, 'error');
                                            input.value = '';
                                            return;
                                        }
                                        
                                        const formData = new FormData();
                                        for (let i = 0; i < files.length; i++) {
                                            formData.append('fotos[]', files[i]);
                                        }
                                        
                                        fetch(`/monitoring/kegiatan/${kegiatanId}/upload-photo`, {
                                            method: 'POST',
                                            body: formData,
                                            headers: {
                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                            }
                                        })
                                        .then(response => {
                                            if (!response.ok) {
                                                return response.text().then(text => {
                                                    try {
                                                        const data = JSON.parse(text);
                                                        throw new Error(data.message || 'Gagal upload foto');
                                                    } catch (e) {
                                                        throw new Error('Server error: ' + text.substring(0, 100));
                                                    }
                                                });
                                            }
                                            return response.json();
                                        })
                                        .then(data => {
                                            console.log('Upload response:', data);
                                            loadEditModalPhotos(kegiatanId);
                                            input.value = '';
                                        })
                                        .catch(error => {
                                            console.error('Upload error:', error);
                                            const errorMsg = error instanceof Error ? error.message : String(error);
                                            showNotification('Error Upload Foto', errorMsg, 'error');
                                            input.value = '';
                                        });
                                    }
                                });
                            }
                        });
                        </script>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeEditModal()"
                        class="px-6 py-2.5 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition font-medium">
                        Batal
                    </button>
                    <div class="flex gap-3">
                        <button type="button" onclick="markAsRealizedFromModal()"
                            class="px-6 py-2.5 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:shadow-lg transition font-semibold flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <span>Terealisasi</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Notification Modal Functions
        function showNotification(title, message, type = 'info') {
            const notifHeader = document.getElementById('notifHeader');
            const notifIcon = document.getElementById('notifIcon');
            const notifTitle = document.getElementById('notifTitle');
            const notifMessage = document.getElementById('notifMessage');
            const notifModal = document.getElementById('notificationModal');

            notifTitle.textContent = title;
            notifMessage.textContent = message;

            // Set color based on type
            if (type === 'success') {
                notifHeader.className = 'bg-gradient-to-r from-green-50 to-emerald-50 px-6 pt-8 pb-4 text-center rounded-t-2xl border-b-2 border-green-100';
                notifIcon.innerHTML = '<svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>';
                notifIcon.className = 'inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-full mb-4';
                document.querySelector('#notificationModal button').className = 'flex-1 px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:shadow-lg transition font-semibold text-sm flex items-center justify-center gap-2';
            } else if (type === 'error') {
                notifHeader.className = 'bg-gradient-to-r from-red-50 to-rose-50 px-6 pt-8 pb-4 text-center rounded-t-2xl border-b-2 border-red-200';
                notifIcon.innerHTML = '<svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>';
                notifIcon.className = 'inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-red-400 to-red-600 rounded-full mb-4';
                document.querySelector('#notificationModal button').className = 'flex-1 px-4 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg hover:shadow-lg transition font-semibold text-sm flex items-center justify-center gap-2';
            } else if (type === 'warning') {
                notifHeader.className = 'bg-gradient-to-r from-yellow-50 to-amber-50 px-6 pt-8 pb-4 text-center rounded-t-2xl border-b-2 border-yellow-200';
                notifIcon.innerHTML = '<svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>';
                notifIcon.className = 'inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-yellow-400 to-amber-600 rounded-full mb-4';
                document.querySelector('#notificationModal button').className = 'flex-1 px-4 py-3 bg-gradient-to-r from-yellow-500 to-amber-600 text-white rounded-lg hover:shadow-lg transition font-semibold text-sm flex items-center justify-center gap-2';
            } else {
                notifHeader.className = 'bg-gradient-to-r from-blue-50 to-blue-100 px-6 pt-8 pb-4 text-center rounded-t-2xl border-b-2 border-blue-200';
                notifIcon.innerHTML = '<svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"/></svg>';
                notifIcon.className = 'inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full mb-4';
                document.querySelector('#notificationModal button').className = 'flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:shadow-lg transition font-semibold text-sm flex items-center justify-center gap-2';
            }

            notifModal.classList.remove('hidden');
        }

        function closeNotificationModal() {
            document.getElementById('notificationModal').classList.add('hidden');
        }

        // Format Rupiah Function
        function formatRupiah(value) {
            // Remove non-digit characters
            const numValue = value.replace(/\D/g, '');
            
            // Add dots every 3 digits from the right
            return numValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        let currentKegiatanId = null;
        const bulan = new URLSearchParams(window.location.search).get('bulan') || new Date().toISOString().split('T')[0].slice(0, 7);

        // Initialize flatpickr for edit modal
        let flatpickrMulai, flatpickrSelesai;

        function initFlatpickr() {
            if (document.getElementById('editDatetime_mulai')) {
                flatpickrMulai = flatpickr('#editDatetime_mulai', {
                    mode: 'single',
                    enableTime: true,
                    dateFormat: 'Y-m-d H:i',
                    altInput: true,
                    altFormat: 'd/m/Y H:i',
                    locale: 'id',
                    time_24hr: true,
                    minuteIncrement: 15,
                    onChange: function(selectedDates) {
                        if (selectedDates.length > 0) {
                            const date = selectedDates[0];
                            document.getElementById('editTanggal_mulai').value = date.toISOString().split('T')[0];
                            document.getElementById('editWaktu_mulai').value = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2, '0');
                        }
                    }
                });
            }

            if (document.getElementById('editDatetime_selesai')) {
                flatpickrSelesai = flatpickr('#editDatetime_selesai', {
                    mode: 'single',
                    enableTime: true,
                    dateFormat: 'Y-m-d H:i',
                    altInput: true,
                    altFormat: 'd/m/Y H:i',
                    locale: 'id',
                    time_24hr: true,
                    minuteIncrement: 15,
                    onChange: function(selectedDates) {
                        if (selectedDates.length > 0) {
                            const date = selectedDates[0];
                            document.getElementById('editTanggal_selesai').value = date.toISOString().split('T')[0];
                            document.getElementById('editWaktu_selesai').value = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2, '0');
                        }
                    }
                });
            }
        }

        function openEditModal(kegiatanId) {
            currentKegiatanId = kegiatanId;
            
            // Fetch kegiatan data
            fetch(`/monitoring/kegiatan/${kegiatanId}/data`)
                .then(response => response.json())
                .then(data => {
                    console.log('Data kegiatan:', data);
                    
                    // Populate form fields
                    document.getElementById('editKegiatanId').value = kegiatanId;
                    document.getElementById('editTema').value = data.tema || '';
                    document.getElementById('editBidang').value = data.bidang || '';
                    document.getElementById('editNama_kegiatan').value = data.nama_kegiatan || '';
                    document.getElementById('editPelaksana').value = data.pelaksana || '';
                    document.getElementById('editJumlah_peserta').value = data.jumlah_peserta || '';
                    
                    // Format anggaran dengan rupiah
                    const anggaran = data.anggaran || '0';
                    document.getElementById('editAnggaran').value = anggaran;
                    document.getElementById('editAnggaran_display').value = formatRupiah(anggaran.toString());
                    
                    document.getElementById('editKeterangan').value = data.keterangan || '';
                    
                    // Set hidden fields dengan waktu dari database
                    document.getElementById('editTanggal_mulai').value = data.tanggal_mulai || '';
                    document.getElementById('editWaktu_mulai').value = data.waktu_mulai || '';
                    document.getElementById('editTanggal_selesai').value = data.tanggal_selesai || '';
                    document.getElementById('editWaktu_selesai').value = data.waktu_selesai || '';
                    
                    // Load photos untuk modal
                    loadEditModalPhotos(kegiatanId);
                    
                    // Show modal
                    document.getElementById('editModal').classList.remove('hidden');
                    
                    // Initialize flatpickr after modal is shown
                    setTimeout(() => {
                        if (flatpickrMulai) flatpickrMulai.destroy();
                        if (flatpickrSelesai) flatpickrSelesai.destroy();
                        initFlatpickr();
                        
                        // Set flatpickr values dengan data dari database
                        if (data.tanggal_mulai && data.waktu_mulai) {
                            const dateStrMulai = `${data.tanggal_mulai} ${data.waktu_mulai}`;
                            console.log('Setting tanggal mulai:', dateStrMulai);
                            flatpickrMulai.setDate(dateStrMulai, true);
                        }
                        if (data.tanggal_selesai && data.waktu_selesai) {
                            const dateStrSelesai = `${data.tanggal_selesai} ${data.waktu_selesai}`;
                            console.log('Setting tanggal selesai:', dateStrSelesai);
                            flatpickrSelesai.setDate(dateStrSelesai, true);
                        }
                    }, 100);
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Gagal', 'Gagal memuat data kegiatan', 'error');
                });
        }

        function loadEditModalPhotos(kegiatanId) {
            fetch(`/monitoring/kegiatan/${kegiatanId}/photos`)
                .then(response => response.json())
                .then(data => {
                    const photosContainer = document.getElementById('editPhotosContainer');
                    const noPhotosMsg = document.getElementById('editNoPhotosMsg');
                    const photoCount = document.getElementById('editPhotoCount');
                    const remainingSlots = document.getElementById('editRemainingSlots');
                    
                    photosContainer.innerHTML = '';
                    
                    if (data.photos && data.photos.length > 0) {
                        noPhotosMsg.classList.add('hidden');
                        photosContainer.classList.remove('hidden');
                        
                        data.photos.forEach(photo => {
                            const photoDiv = document.createElement('div');
                            photoDiv.className = 'relative group';
                            photoDiv.innerHTML = `
                                <img src="/storage/${photo.foto_path}" alt="Foto" class="w-full h-24 sm:h-32 object-cover rounded-lg" />
                                <button type="button" class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition delete-photo-btn" data-photo-id="${photo.id}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                            `;
                            photosContainer.appendChild(photoDiv);
                            
                            photoDiv.querySelector('.delete-photo-btn').addEventListener('click', function(e) {
                                e.preventDefault();
                                deleteModalPhoto(photo.id, kegiatanId);
                            });
                        });
                    } else {
                        noPhotosMsg.classList.remove('hidden');
                        photosContainer.classList.add('hidden');
                    }
                    
                    photoCount.textContent = data.photos.length;
                    remainingSlots.textContent = 5 - data.photos.length;
                    
                    // Update upload button state
                    const uploadBtn = document.getElementById('editUploadBtn');
                    if (data.photos.length >= 5) {
                        uploadBtn.disabled = true;
                        uploadBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    } else {
                        uploadBtn.disabled = false;
                        uploadBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                })
                .catch(error => {
                    console.error('Error loading photos:', error);
                });
        }

        function deleteModalPhoto(photoId, kegiatanId) {
            fetch(`/monitoring/kegiatan/${kegiatanId}/photo/${photoId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        try {
                            const data = JSON.parse(text);
                            throw new Error(data.message || `HTTP Error ${response.status}`);
                        } catch (e) {
                            throw new Error('Server error: ' + text.substring(0, 100));
                        }
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    loadEditModalPhotos(kegiatanId);
                } else {
                    showNotification('Gagal', data.message || 'Gagal menghapus foto', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMsg = error instanceof Error ? error.message : String(error);
                showNotification('Error', 'Terjadi kesalahan saat menghapus foto:\n\n' + errorMsg, 'error');
            });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editForm').reset();
            document.getElementById('editFotoInput').value = '';
            document.getElementById('editAnggaran_display').value = '';
            document.getElementById('editAnggaran').value = '';
        }

        // Handle edit modal photo upload
        document.addEventListener('DOMContentLoaded', function() {
            // Handle anggaran display input with rupiah formatting
            const anggaran_display = document.getElementById('editAnggaran_display');
            const anggaran_hidden = document.getElementById('editAnggaran');
            
            if (anggaran_display && anggaran_hidden) {
                anggaran_display.addEventListener('input', function() {
                    // Get only digits
                    const numValue = this.value.replace(/\D/g, '');
                    
                    // Update hidden field dengan value numeric
                    anggaran_hidden.value = numValue;
                    
                    // Format display dengan rupiah
                    this.value = formatRupiah(numValue);
                });
            }
            
            const editFotoInput = document.getElementById('editFotoInput');
            const editUploadBtn = document.getElementById('editUploadBtn');
            const editRemainingSlots = document.getElementById('editRemainingSlots');
            
            if (editFotoInput) {
                editFotoInput.addEventListener('change', function() {
                    const files = this.files;
                    const currentRemaining = parseInt(editRemainingSlots.textContent);
                    
                    if (files.length > currentRemaining) {
                        alert(`Anda hanya bisa menambahkan ${currentRemaining} foto lagi (maksimal 5 foto per kegiatan). Anda memilih ${files.length} foto.`);
                        this.value = '';
                        editUploadBtn.disabled = true;
                    } else {
                        editUploadBtn.disabled = files.length === 0;
                    }
                });
            }
            
            if (editUploadBtn) {
                editUploadBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const kegiatanId = document.getElementById('editKegiatanId').value;
                    const files = editFotoInput.files;
                    
                    if (files.length === 0) {
                        alert('Pilih foto terlebih dahulu');
                        return;
                    }
                    
                    // Client-side validation
                    const fileArray = Array.from(files);
                    const maxFileSize = 5 * 1024 * 1024; // 5MB in bytes
                    const remainingSlots = parseInt(editRemainingSlots.textContent);
                    
                    // Check file sizes
                    let oversizedFiles = [];
                    for (let file of fileArray) {
                        if (file.size > maxFileSize) {
                            oversizedFiles.push(`${file.name} (${(file.size / (1024 * 1024)).toFixed(2)} MB)`);
                        }
                    }
                    
                    if (oversizedFiles.length > 0) {
                        alert(`❌ Foto terlalu besar!\n\nFoto yang melebihi 5MB:\n${oversizedFiles.join('\n')}\n\nSilakan pilih foto dengan ukuran maksimal 5MB per file.`);
                        editFotoInput.value = '';
                        return;
                    }
                    
                    // Check total photos count
                    if (files.length > remainingSlots) {
                        alert(`❌ Terlalu banyak foto!\n\nAnda memilih ${files.length} foto, tapi slot yang tersedia hanya ${remainingSlots}.\n\nMaksimal 5 foto per kegiatan. Silakan pilih ${remainingSlots} foto atau lebih sedikit.`);
                        editFotoInput.value = '';
                        return;
                    }
                    
                    const formData = new FormData();
                    for (let i = 0; i < files.length; i++) {
                        formData.append('fotos[]', files[i]);
                    }
                    
                    fetch(`/monitoring/kegiatan/${kegiatanId}/upload-photo`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                try {
                                    const data = JSON.parse(text);
                                    throw new Error(data.message || `HTTP Error ${response.status}`);
                                } catch (e) {
                                    throw new Error('Server error: ' + text.substring(0, 100));
                                }
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            loadEditModalPhotos(kegiatanId);
                            editFotoInput.value = '';
                            editUploadBtn.disabled = true;
                        } else {
                            alert('❌ Gagal upload foto:\n\n' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Upload error:', error);
                        const errorMsg = error instanceof Error ? error.message : String(error);
                        alert('❌ Error upload foto:\n\n' + errorMsg);
                    });
                });
            }
            const editForm = document.getElementById('editForm');
            if (editForm) {
                editForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const kegiatanId = document.getElementById('editKegiatanId').value;
                    const formData = new FormData(this);
                    const data = Object.fromEntries(formData);
                    
                    fetch(`/monitoring/kegiatan/${kegiatanId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Kegiatan berhasil diperbarui');
                            closeEditModal();
                            // Reload page
                            window.location.href = window.location.href;
                        } else {
                            alert('Gagal menyimpan perubahan: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menyimpan');
                    });
                });
            }

            // Close modal when clicking outside
            const editModal = document.getElementById('editModal');
            if (editModal) {
                editModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeEditModal();
                    }
                });
            }
        });

        function markAsRealizedFromModal() {
            const kegiatanId = document.getElementById('editKegiatanId').value;
            
            // Validasi form
            const editForm = document.getElementById('editForm');
            if (!editForm.checkValidity()) {
                alert('Mohon isi semua field yang diperlukan');
                return;
            }

            // Simpan kegiatanId untuk dipakai di confirmRealizedAction
            window.pendingKegiatanId = kegiatanId;
            
            // Tampilkan confirm modal
            document.getElementById('confirmRealizedModal').classList.remove('hidden');
        }

        function closeConfirmRealizedModal() {
            document.getElementById('confirmRealizedModal').classList.add('hidden');
            window.pendingKegiatanId = null;
        }

        function confirmRealizedAction() {
            const kegiatanId = window.pendingKegiatanId;
            if (!kegiatanId) return;
            
            // Close confirm modal
            closeConfirmRealizedModal();

            // Ambil data dari form
            const editForm = document.getElementById('editForm');
            const formData = new FormData(editForm);
            const formDataObj = Object.fromEntries(formData);
            
            // Simpan perubahan TERLEBIH DAHULU
            fetch(`/monitoring/kegiatan/${kegiatanId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formDataObj)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Setelah save sukses, baru tandai sebagai realized
                    markAsRealizedAfterSave(kegiatanId);
                } else {
                    alert('Gagal menyimpan perubahan: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Save error:', error);
                alert('Terjadi kesalahan saat menyimpan');
            });
        }

        function markAsRealizedAfterSave(kegiatanId) {
            // Mark as realized setelah data tersimpan
            fetch(`/monitoring/kegiatan/${kegiatanId}/mark-as-realized`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect ke laporan kegiatan
                    window.location.href = `/laporan/kegiatan?bulan=${bulan}`;
                } else {
                    alert('Gagal menandai sebagai terealizasi');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menandai terealizasi');
            });
        }

        function markAsRealizedAndShowModal(kegiatanId) {
            openEditModal(kegiatanId);
        }
    </script>
</x-app-layout>
