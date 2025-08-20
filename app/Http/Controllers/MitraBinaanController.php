<?php

namespace App\Http\Controllers;

use App\Models\MitraBinaan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MitraBinaanImport;
use Barryvdh\DomPDF\Facade\Pdf;

class MitraBinaanController extends Controller
{
    // Menampilkan daftar data
    public function index()
    {
        $mitra = MitraBinaan::paginate(15); // Ambil 15 data per halaman
        return view('mitra.index', compact('mitra'));
    }

    

    // Menampilkan form tambah data
    public function create()
    {
        return view('mitra.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'No' => 'required|numeric|unique:mitra_binaan,No',
            'Nama_Mitra_Binaan' => 'required|string|max:255',
            'Jumlah_Realisasi_Rp' => 'required|numeric',
        ]);

        MitraBinaan::create($request->all());
        return redirect()->route('mitra.index')->with('success', 'Mitra Binaan berhasil ditambahkan.');
    }
    
    // Menampilkan detail satu data (opsional)
    public function show(MitraBinaan $mitra)
    {
        return view('mitra.show', compact('mitra'));
    }

    // Menampilkan form edit data
    public function edit(MitraBinaan $mitra)
    {
        return view('mitra.edit', compact('mitra'));
    }

    // Mengupdate data
    public function update(Request $request, MitraBinaan $mitra)
    {
        $request->validate([
            'Nama_Mitra_Binaan' => 'required|string|max:255',
            'Jumlah_Realisasi_Rp' => 'required|numeric',
        ]);

        $mitra->update($request->all());
        return redirect()->route('mitra.index')->with('success', 'Data Mitra Binaan berhasil diperbarui.');
    }

    // Menghapus data
    public function destroy(MitraBinaan $mitra)
    {
        $mitra->delete();
        return redirect()->route('mitra.index')->with('success', 'Data Mitra Binaan berhasil dihapus.');
    }

    // Menampilkan form upload Excel
    public function showImportForm()
    {
        return view('mitra.import');
    }

    // Memproses file Excel yang diupload
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);
        
        Excel::import(new MitraBinaanImport, $request->file('file'));
        
        return redirect()->route('mitra.index')->with('success', 'Data berhasil diimpor!');
    }

    // Membuat laporan PDF
    public function generateReport()
    {
        $mitra = MitraBinaan::all();
        $pdf = Pdf::loadView('mitra.report', compact('mitra'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-mitra-binaan-' . date('Y-m-d') . '.pdf');
    }
}