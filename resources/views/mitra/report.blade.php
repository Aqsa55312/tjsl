<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Mitra Binaan</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #777; text-align: left; padding: 6px; font-size: 9px; word-wrap: break-word; }
        th { background-color: #f2f2f2; font-weight: bold; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 20px; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <h1>Laporan Data Mitra Binaan</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mitra</th>
                <th>Kantor Cabang</th>
                <th>Provinsi</th>
                <th>Jumlah Realisasi (Rp)</th>
                <th>Outstanding (Rp)</th>
                <th>Kolektabilitas</th>
                <th>Tgl Realisasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mitra as $item)
            <tr>
                <td>{{ $item->No }}</td>
                <td>{{ $item->Nama_Mitra_Binaan }}</td>
                <td>{{ $item->Kantor_Cabang }}</td>
                <td>{{ $item->Provinsi }}</td>
                <td style="text-align: right;">{{ number_format($item->Jumlah_Realisasi_Rp, 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format($item->Outstanding_Rp, 0, ',', '.') }}</td>
                <td>{{ $item->Kolektabilitas_BUMN }}</td>
                <td>{{ $item->Tanggal_Realisasi ? date('d-m-Y', strtotime($item->Tanggal_Realisasi)) : '' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">Tidak ada data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>