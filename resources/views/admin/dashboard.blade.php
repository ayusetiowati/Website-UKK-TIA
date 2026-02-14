@extends('admin.layout.app')

@section('title', 'Dashboard Admin')

@section('content')
<div style="background-color: #f8f9fc; min-height: 100vh; padding: 20px;">

    <!-- Header -->
    <div style="margin-bottom: 30px;">
        <h3 style="color: #5a5c69; font-weight: 700;">Welcome Admin</h3>
        <p style="color: #858796;">Sistem Sarana Pengaduan Sekolah</p>
    </div>

    <!-- CARD STATISTIK -->
    <div class="row align-items-stretch">

        {{-- STYLE CARD (SAMAKAN UKURAN) --}}
        @php
            $cardStyle = "
                background:#fff;
                border-radius:10px;
                box-shadow:0 0.15rem 1.75rem rgba(58,59,69,.1);
                min-height:140px;
                display:flex;
                align-items:center;
            ";
        @endphp

        <!-- TOTAL -->
        <div class="col-md-3 mb-4">
            <div style="{{ $cardStyle }}; border-top:4px solid #0056b3;">
                <div style="padding:25px;width:100%;">
                    <h5 style="color:#858796;font-weight:600;">TOTAL PENGADUAN</h5>
                    <h2 style="font-weight:700;">{{ $totalPengaduan }}</h2>
                </div>
            </div>
        </div>

        <!-- MENUNGGU -->
        <div class="col-md-3 mb-4">
            <div style="{{ $cardStyle }}; border-top:4px solid #0056b3;">
                <div style="padding:25px;width:100%;">
                    <h5 style="color:#858796;font-weight:600;">PENGADUAN MENUNGGU</h5>
                    <h2 style="font-weight:700;">{{ $pengaduanMenunggu }}</h2>
                </div>
            </div>
        </div>

        <!-- PROSES -->
        <div class="col-md-3 mb-4">
            <div style="{{ $cardStyle }}; border-top:4px solid #0056b3;">
                <div style="padding:25px;width:100%;">
                    <h5 style="color:#858796;font-weight:600;">PENGADUAN PROSES</h5>
                    <h2 style="font-weight:700;">{{ $pengaduanProses }}</h2>
                </div>
            </div>
        </div>

        <!-- SELESAI -->
        <div class="col-md-3 mb-4">
            <div style="{{ $cardStyle }}; border-top:4px solid #0056b3;">
                <div style="padding:25px;width:100%;">
                    <h5 style="color:#858796;font-weight:600;">PENGADUAN SELESAI</h5>
                    <h2 style="font-weight:700;">{{ $pengaduanSelesai }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- PENGADUAN TERBARU -->
    <div style="margin-top:30px;">
        <div style="background:#fff;border-radius:10px;box-shadow:0 0.15rem 1.75rem rgba(58,59,69,.1);">

            <!-- HEADER -->
            <div style="padding:20px 25px;border-bottom:1px solid #0056b3;display:flex;justify-content:space-between;">
                <h5 style="font-weight:700;">Pengaduan Terbaru (Hari Ini)</h5>
                <a href="{{ route('admin.laporan') }}" style="color:#0056b3;font-weight:600;">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- LIST -->
            <div>
                @forelse ($pengaduanTerbaru as $item)
                <div style="padding:20px 25px;border-bottom:1px solid #e3e6f0;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">

                        <div>
                            <div style="font-weight:600;">
                                {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                            </div>

                            <div style="font-size:0.85rem;color:#858796;">
                                <i class="fas fa-user"></i>
                                {{ $item->input->siswa->nama ?? 'Anonim' }}
                                &nbsp; | &nbsp;
                                <i class="fas fa-clock"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_aspirasi)->locale('id')->translatedFormat('d F Y') }}
                            </div>
                        </div>

                        <div>
                            @if ($item->status == 'menunggu')
                                <span style="background:#fbe6e4;color:#e74a3b;padding:5px 12px;border-radius:20px;">
                                    Menunggu
                                </span>
                            @elseif ($item->status == 'proses')
                                <span style="background:#fef6e6;color:#f6c23e;padding:5px 12px;border-radius:20px;">
                                    Proses
                                </span>
                            @else
                                <span style="background:#d1f7e8;color:#1cc88a;padding:5px 12px;border-radius:20px;">
                                    Selesai
                                </span>
                            @endif
                        </div>

                    </div>
                </div>
                @empty
                <div style="padding:20px;text-align:center;color:#858796;">
                    Tidak ada pengaduan hari ini
                </div>
                @endforelse
            </div>

        </div>
    </div>

</div>
@endsection
