<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Ubah Data Gaji') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <form action="{{ route('gajis.update', $gaji->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="mb-4">
                            <label for="periode_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Periode*</label>
                            <select name="periode_id" id="periode_id" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                                <option value="">Pilih Periode</option>
                                @foreach ($periodes as $periode)
                                    <option value="{{ $periode->id }}" {{ $gaji->periode_id == $periode->id ? 'selected' : '' }}>{{ $periode->periode_awal }} - {{ $periode->periode_akhir }}</option>
                                @endforeach
                            </select>
                        </div>  
                        <div class="mb-4">
                            <label for="karyawan_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Karyawan*</label>
                            <select name="karyawan_id" id="karyawan_id" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                                <option value="">Pilih Karyawan</option>
                                @foreach ($karyawans as $karyawan)
                                    <option value="{{ $karyawan->id }}" {{ $gaji->karyawan_id == $karyawan->id ? 'selected' : '' }}>{{ $karyawan->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="gaji_pokok" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gaji Pokok*</label>
                            <input type="number" min="0" name="gaji_pokok" id="gaji_pokok" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="{{ $gaji->gaji_pokok }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="lembur" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lembur*</label>
                            <input type="number" min="0" name="lembur" id="lembur" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="{{ $gaji->lembur }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="pinjaman_karyawan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pinjaman Karyawan*</label>
                            <input type="number" min="0" name="pinjaman_karyawan" id="pinjaman_karyawan" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="{{ $gaji->pinjaman_karyawan }}" required>
                        </div>                      
                        <button class="inline-block px-4 py-2 mb-4 font-bold text-white bg-blue-500 rounded hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
