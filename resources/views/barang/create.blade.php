<x-layout title="Form Input Data Buku">
    <div class="max-w-xl mx-auto p-6 bg-white rounded-lg shadow-md mt-10">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Form Input Data Buku</h1>

        <form id="bukuForm" class="space-y-4 " action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div>
                <label for="nama_buku" class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Buku <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama_buku" name="nama_buku"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    placeholder="Masukkan nama buku">
                @error('nama_buku')
                    <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
            </div>


            <div>
                <label for="tanggal_terbit" class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal Terbit <span class="text-red-500">*</span>
                </label>
                <input type="date" id="tanggal_terbit" name="tanggal_terbit"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                @error('tanggal_terbit')
                    <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="kode_buku" class="block text-sm font-medium text-gray-700 mb-1">
                    ID Buku <span class="text-red-500">*</span>
                </label>
                <input type="text" id="kode_buku" name="kode_buku"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    placeholder="Masukkan ID buku">
                @error('kode_buku')
                    <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kategori <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($kategori as $jenis)
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="kategori[]" value="{{ $jenis->id }}"
                                class="form-checkbox text-green-500">
                            <span class="ml-2">{{ $jenis->nama_kategori }}</span>
                        </label>
                    @endforeach
                </div>
                @error('kategori')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="penerbit_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Penerbit <span class="text-red-500">*</span>
                </label>
                <select id="penerbit_id" name="penerbit_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    @foreach ($penerbit as $terbit)
                        <option value="{{ $terbit->id }}">{{ $terbit->nama_penerbit }} </option>
                    @endforeach
                </select>
            </div>


            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-md shadow-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
    <x-slot:footer>
        asf
    </x-slot:footer>
</x-layout>
