@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="mb-4">
        <label for="No" class="block text-gray-700 text-sm font-bold mb-2">No (ID Unik):</label>
        <input type="number" name="No" id="No" value="{{ old('No', $mitra->No ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required @isset($mitra->No) readonly @endisset>
    </div>
    <div class="mb-4">
        <label for="Nama_Mitra_Binaan" class="block text-gray-700 text-sm font-bold mb-2">Nama Mitra:</label>
        <input type="text" name="Nama_Mitra_Binaan" id="Nama_Mitra_Binaan" value="{{ old('Nama_Mitra_Binaan', $mitra->Nama_Mitra_Binaan ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
    </div>
    <div class="mb-4">
        <label for="Regional_Office" class="block text-gray-700 text-sm font-bold mb-2">Regional Office:</label>
        <input type="text" name="Regional_Office" id="Regional_Office" value="{{ old('Regional_Office', $mitra->Regional_Office ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
    </div>
    <div class="mb-4">
        <label for="Kantor_Cabang" class="block text-gray-700 text-sm font-bold mb-2">Kantor Cabang:</label>
        <input type="text" name="Kantor_Cabang" id="Kantor_Cabang" value="{{ old('Kantor_Cabang', $mitra->Kantor_Cabang ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
    </div>
     <div class="mb-4 md:col-span-2">
        <label for="Alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat:</label>
        <textarea name="Alamat" id="Alamat" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('Alamat', $mitra->Alamat ?? '') }}</textarea>
    </div>
    <div class="mb-4">
        <label for="Tanggal_Realisasi" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Realisasi:</label>
        <input type="date" name="Tanggal_Realisasi" id="Tanggal_Realisasi" value="{{ old('Tanggal_Realisasi', $mitra->Tanggal_Realisasi ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
    </div>
     <div class="mb-4">
        <label for="Jumlah_Realisasi_Rp" class="block text-gray-700 text-sm font-bold mb-2">Jumlah Realisasi (Rp):</label>
        <input type="number" name="Jumlah_Realisasi_Rp" id="Jumlah_Realisasi_Rp" value="{{ old('Jumlah_Realisasi_Rp', $mitra->Jumlah_Realisasi_Rp ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
    </div>
    </div>

<div class="flex items-center justify-end mt-6">
    <a href="{{ route('mitra.index') }}" class="text-gray-600 hover:text-gray-800 font-bold py-2 px-4 rounded mr-2">
        Batal
    </a>
    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
        Simpan Data
    </button>
</div>