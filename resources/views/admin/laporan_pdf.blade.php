<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aspirasi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width:100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border:1px solid #000; padding:6px; }
        th { background:#f2f2f2; text-align:center; }
        h2, h4 { text-align:center; margin:0; }
    </style>
</head>
<body>

<h2>LAPORAN ASPIRASI</h2>
<h4>Sistem Sarana Pengaduan Sekolah</h4>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Keterangan</th>
            <th>Tanggapan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($aspirasi as $i => $a)
        <tr>
            <td align="center">{{ $i + 1 }}</td>
            <td>{{ $a->input->siswa->nama ?? 'Anonim' }}</td>
            <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>
            <td>{{ $a->input->lokasi ?? '-' }}</td>
            <td>
                {{ \Carbon\Carbon::parse($a->input->tanggal_input)->format('d-m-Y') }}
            </td>
            <td align="center">{{ ucfirst($a->status) }}</td>
            <td>{{ $a->input->keterangan ?? '-' }}</td>

            {{-- ✅ PERBAIKAN DI SINI --}}
            <td>
                @forelse ($a->feedback as $f)
                    - {{ $f->isi }}<br>
                @empty
                    Belum ada
                @endforelse
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
