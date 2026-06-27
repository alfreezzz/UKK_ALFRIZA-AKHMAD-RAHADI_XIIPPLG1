<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Slip Gaji') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-xl">
                <div class="p-6">

                    {{-- Header bar --}}
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Daftar Slip Gaji</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola data penggajian karyawan</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('gajis.export', array_merge(request()->query())) }}"
                               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition-colors duration-150 bg-green-600 rounded-lg hover:bg-green-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                Export CSV
                            </a>
                            <a href="{{ route('gajis.create') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition-colors duration-150 bg-blue-600 rounded-lg hover:bg-blue-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Data Gaji
                            </a>
                        </div>
                    </div>

                    {{-- Filter bar --}}
                    <form method="GET" action="{{ route('gajis.index') }}" class="mb-6">
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <div class="flex-1">
                                <input type="text"
                                       name="search"
                                       placeholder="Cari nama karyawan..."
                                       value="{{ request('search') }}"
                                       class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <select name="periode_id"
                                    class="px-4 py-2 text-sm border border-gray-200 rounded-lg dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Periode</option>
                                @foreach ($periodes as $periode)
                                    <option value="{{ $periode->id }}" {{ request('periode_id') == $periode->id ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::parse($periode->periode_awal)->format('M Y') }} - {{ \Carbon\Carbon::parse($periode->periode_akhir)->format('M Y') }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition-colors duration-150 bg-gray-600 rounded-lg hover:bg-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Cari
                            </button>
                            @if (request('search') || request('periode_id'))
                                <a href="{{ route('gajis.index') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 transition-colors duration-150 bg-gray-100 rounded-lg dark:text-gray-300 dark:bg-gray-600 hover:bg-gray-200 dark:hover:bg-gray-500">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>

                    {{-- Table --}}
                    <div class="overflow-x-auto border border-gray-200 rounded-lg dark:border-gray-700">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700/50">
                                <tr>
                                    <th class="w-12 px-4 py-3 text-xs font-semibold tracking-wider text-center text-gray-500 uppercase dark:text-gray-400">No</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Nama</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-right text-gray-500 uppercase dark:text-gray-400">Gaji Pokok</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-right text-gray-500 uppercase dark:text-gray-400">Lembur</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-right text-gray-500 uppercase dark:text-gray-400">Total Penghasilan</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-right text-gray-500 uppercase dark:text-gray-400">Pinjaman</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-right text-gray-500 uppercase dark:text-gray-400">Gaji Bersih</th>
                                    <th class="w-32 px-4 py-3 text-xs font-semibold tracking-wider text-center text-gray-500 uppercase dark:text-gray-400">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100 dark:divide-gray-700 dark:bg-gray-800">
                                @forelse ($gajis as $gaji)
                                    <tr class="transition-colors duration-100 hover:bg-gray-50 dark:hover:bg-gray-700/30">
                                        <td class="px-4 py-3 text-sm text-center text-gray-500 dark:text-gray-400">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-gray-100">
                                            {{ $gaji->karyawan->nama }}
                                        </td>
                                        <td class="px-4 py-3 font-mono text-sm text-right text-gray-600 dark:text-gray-400">
                                            Rp {{ number_format($gaji->gaji_pokok, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 font-mono text-sm text-right text-gray-600 dark:text-gray-400">
                                            Rp {{ number_format($gaji->lembur, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 font-mono text-sm text-right text-gray-600 dark:text-gray-400">
                                            Rp {{ number_format($gaji->total_penghasilan, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 font-mono text-sm text-right">
                                            @if ($gaji->pinjaman_karyawan > 0)
                                                <span class="text-red-600 dark:text-red-400">
                                                    Rp {{ number_format($gaji->pinjaman_karyawan, 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 font-mono text-sm font-semibold text-right text-green-600 dark:text-green-400">
                                            Rp {{ number_format($gaji->gaji_bersih, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('gajis.print', $gaji->id) }}"
                                                   target="_blank"
                                                   class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 hover:bg-blue-200 dark:text-blue-300 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 rounded-md transition-colors duration-150">
                                                    Print
                                                </a>
                                                <a href="{{ route('gajis.edit', $gaji->id) }}"
                                                   class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-yellow-700 bg-yellow-100 hover:bg-yellow-200 dark:text-yellow-300 dark:bg-yellow-900/30 dark:hover:bg-yellow-900/50 rounded-md transition-colors duration-150">
                                                    Edit
                                                </a>
                                                <form action="{{ route('gajis.destroy', $gaji->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus gaji ini?')"
                                                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-100 hover:bg-red-200 dark:text-red-300 dark:bg-red-900/30 dark:hover:bg-red-900/50 rounded-md transition-colors duration-150">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-10 text-sm text-center text-gray-400 dark:text-gray-500">
                                            Belum ada data gaji.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>