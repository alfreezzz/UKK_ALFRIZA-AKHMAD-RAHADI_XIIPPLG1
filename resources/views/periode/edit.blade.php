<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Ubah Data Periode') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <form action="{{ route('periodes.update', $periode->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="mb-4">
                            <label for="periode_awal" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Periode Awal*</label>
                            <input type="date" name="periode_awal" id="periode_awal" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="{{ $periode->periode_awal }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="periode_akhir" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Periode Akhir*</label>
                            <input type="date" name="periode_akhir" id="periode_akhir" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" value="{{ $periode->periode_akhir }}" required>
                        </div>
                        <button class="inline-block px-4 py-2 mb-4 font-bold text-white bg-blue-500 rounded hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
