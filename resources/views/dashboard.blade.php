<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            {{-- Total Gaji Bersih --}}
            <div class="mb-6 overflow-hidden shadow-sm bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl dark:from-blue-600 dark:to-blue-700">
                <div class="p-6">
                    <p class="text-sm font-medium text-blue-100">Total Gaji Bersih</p>
                    <p class="mt-2 text-4xl font-bold text-white">Rp {{ number_format($totalGajiAmount, 0, ',', '.') }}</p>
                    <p class="mt-2 text-sm text-blue-100">Jumlah total gaji bersih seluruh karyawan</p>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2 lg:grid-cols-4">
                {{-- Total Karyawan --}}
                <div class="overflow-hidden bg-white shadow-sm rounded-xl dark:bg-gray-800">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Karyawan</p>
                                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalKaryawan }}</p>
                            </div>
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                        </div>
                        <a href="{{ route('karyawans.index') }}" class="inline-flex mt-4 text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                            Lihat Selengkapnya →
                        </a>
                    </div>
                </div>

                {{-- Total Jabatan --}}
                <div class="overflow-hidden bg-white shadow-sm rounded-xl dark:bg-gray-800">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Jabatan</p>
                                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalJabatan }}</p>
                            </div>
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-green-100 rounded-lg dark:bg-green-900/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                            </div>
                        </div>
                        <a href="{{ route('jabatans.index') }}" class="inline-flex mt-4 text-sm font-medium text-green-600 hover:text-green-700 dark:text-green-400 dark:hover:text-green-300">
                            Lihat Selengkapnya →
                        </a>
                    </div>
                </div>

                {{-- Total Periode --}}
                <div class="overflow-hidden bg-white shadow-sm rounded-xl dark:bg-gray-800">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Periode</p>
                                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalPeriode }}</p>
                            </div>
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-purple-100 rounded-lg dark:bg-purple-900/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                        <a href="{{ route('periodes.index') }}" class="inline-flex mt-4 text-sm font-medium text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300">
                            Lihat Selengkapnya →
                        </a>
                    </div>
                </div>

                {{-- Total Data Gaji --}}
                <div class="overflow-hidden bg-white shadow-sm rounded-xl dark:bg-gray-800">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Slip Gaji</p>
                                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $totalGaji }}</p>
                            </div>
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-orange-100 rounded-lg dark:bg-orange-900/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <a href="{{ route('gajis.index') }}" class="inline-flex mt-4 text-sm font-medium text-orange-600 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300">
                            Lihat Selengkapnya →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Quick Start Section --}}
            <div class="mb-6 overflow-hidden bg-white shadow-sm rounded-xl dark:bg-gray-800">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Akses Cepat</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <a href="{{ route('karyawans.create') }}" class="inline-flex items-center gap-3 px-4 py-3 text-sm font-medium text-blue-600 transition-colors duration-150 rounded-lg dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Karyawan
                        </a>
                        <a href="{{ route('jabatans.create') }}" class="inline-flex items-center gap-3 px-4 py-3 text-sm font-medium text-green-600 transition-colors duration-150 rounded-lg dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Jabatan
                        </a>
                        <a href="{{ route('periodes.create') }}" class="inline-flex items-center gap-3 px-4 py-3 text-sm font-medium text-purple-600 transition-colors duration-150 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-purple-900/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Periode
                        </a>
                        <a href="{{ route('gajis.create') }}" class="inline-flex items-center gap-3 px-4 py-3 text-sm font-medium text-orange-600 transition-colors duration-150 rounded-lg dark:text-orange-400 hover:bg-orange-50 dark:hover:bg-orange-900/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Gaji
                        </a>
                    </div>
                </div>
            </div>

            {{-- Recent Karyawans --}}
            <div class="overflow-hidden bg-white shadow-sm rounded-xl dark:bg-gray-800">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Karyawan Terbaru</h3>
                        <a href="{{ route('karyawans.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                            Lihat Semua →
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase dark:text-gray-400">Nama</th>
                                <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase dark:text-gray-400">NIK</th>
                                <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase dark:text-gray-400">Email</th>
                                <th class="px-6 py-3 text-xs font-semibold tracking-wider text-left text-gray-600 uppercase dark:text-gray-400">Jabatan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100 dark:bg-gray-800 dark:divide-gray-700">
                            @forelse ($recentKaryawans as $karyawan)
                                <tr class="transition-colors duration-100 hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                    <td class="px-6 py-4">
                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $karyawan->nama }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-mono text-sm text-gray-600 dark:text-gray-400">{{ $karyawan->nik }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $karyawan->email }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                            {{ $karyawan->jabatan->jabatan ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-sm text-center text-gray-500 dark:text-gray-400">
                                        Belum ada data karyawan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
