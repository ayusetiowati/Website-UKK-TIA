@extends('kepsek.layout.app')

@section('title', 'Dashboard Kepala Sekolah')

@section('content')
<div class="container-fluid" style="background-color: #f8f9fc; min-height: 100vh; padding: 20px;">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="text-dark font-weight-bold">Selamat Datang, Kepala Sekolah</h3>
        <p class="text-secondary">Sistem Sarana Pengaduan Sekolah</p>
    </div>

    <!-- STATISTIK -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body">
                    <h6 class="text-secondary font-weight-bold">Total Pengaduan</h6>
                    <h3 class="font-weight-bold">{{ $totalPengaduan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body">
                    <h6 class="text-secondary font-weight-bold">Pengaduan Proses</h6>
                    <h3 class="font-weight-bold">{{ $pengaduanProses }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-left-success">
                <div class="card-body">
                    <h6 class="text-secondary font-weight-bold">Pengaduan Selesai</h6>
                    <h3 class="font-weight-bold">{{ $pengaduanSelesai }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- PENGADUAN TERBARU -->
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold mb-0">Pengaduan Terbaru (Hari Ini)</h6>
            <a href="{{ route('admin.laporan') }}" class="text-primary font-weight-bold">
                Lihat Semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="list-group list-group-flush">
            @forelse ($pengaduanTerbaru as $item)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <div class="font-weight-bold">{{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}</div>
                    <small class="text-secondary">
                        <i class="fas fa-user"></i> {{ $item->input->siswa->nama ?? 'Anonim' }} |
                        <i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($item->tanggal_aspirasi)->locale('id')->translatedFormat('d F Y') }}
                    </small>
                </div>

                <div>
                    @if ($item->status == 'menunggu')
                        <span class="badge bg-danger">Menunggu</span>
                    @elseif ($item->status == 'proses')
                        <span class="badge bg-warning text-dark">Proses</span>
                    @else
                        <span class="badge bg-success">Selesai</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="list-group-item text-center text-secondary">
                Tidak ada pengaduan hari ini
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
