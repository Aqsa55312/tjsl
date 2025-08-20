<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Mitra Binaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(auth()->user()->role == 'admin')
                    <div class="mb-4 flex flex-wrap justify-between items-center gap-4">
                        <a href="{{ route('mitra.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Tambah Mitra
                        </a>
                        <div class="flex flex-wrap gap-2">
                           <a href="{{ route('mitra.import.form') }}" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">
                               Upload Excel
                           </a>
                           <a href="{{ route('mitra.report') }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                               Download Laporan
                           </a>
                       </div>
                    </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mitra</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kantor Cabang</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Realisasi (Rp)</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kolektabilitas</th>
                                    @if(auth()->user()->role == 'admin')
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($mitra as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->No }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->Nama_Mitra_Binaan }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->Kantor_Cabang }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ number_format($item->Jumlah_Realisasi_Rp, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $item->Kolektabilitas_BUMN }}</td>
                                    @if(auth()->user()->role == 'admin')
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                        <a href="{{ route('mitra.edit', $item->No) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form action="{{ route('mitra.destroy', $item->No) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 ml-4">Hapus</button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                        Tidak ada data ditemukan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $mitra->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>