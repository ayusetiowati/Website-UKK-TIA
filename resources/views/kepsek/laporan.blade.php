@extends('kepsek.layout.app')

@section('title', 'Laporan Aspirasi Kepala Sekolah')

@section('content')
<link rel="stylesheet" href="{{ asset('asset/css/laporan.css') }}">

<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Aspirasi</h1>

        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">
                Total: {{ $aspirasi->count() }} aspirasi
            </span>

            <a href="{{ route('admin.laporan.export.pdf') }}"
               class="btn btn-danger btn-sm shadow">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
        </div>
    </div>

    @if($aspirasi->count() > 0)
    <div class="row g-4">

        @foreach ($aspirasi as $a)
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card shadow h-100 py-2 aspirasi-card">
                <div class="card-body">

                    {{-- HEADER CARD --}}
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                {{ $a->kategori->nama_kategori ?? 'Tidak Berkategori' }}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $a->input->siswa->nama ?? 'Anonim' }}
                            </div>
                        </div>

                        <span class="badge badge-{{ 
                            $a->status == 'menunggu' ? 'warning' : 
                            ($a->status == 'proses' ? 'info' : 'success') 
                        }}">
                            {{ ucfirst($a->status) }}
                        </span>
                    </div>

                    {{-- INFORMASI SINGKAT --}}
                    <div class="mb-3">
                        <div class="row mb-2">
                            <div class="col-6">
                                <small class="text-muted">Lokasi</small>
                                <p class="mb-0 font-weight-bold">{{ $a->input->lokasi ?? '-' }}</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Tanggal</small>
                                <p class="mb-0 font-weight-bold">
                                    {{ \Carbon\Carbon::parse($a->input->tanggal_input)->locale('id')->translatedFormat('d F Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- KETERANGAN SINGKAT --}}
                    <div class="mb-3">
                        <p class="mb-0">
                            {{ Str::limit($a->input->keterangan, 100) }}
                            @if(Str::length($a->input->keterangan) > 100)
                                <a href="#" data-toggle="modal"
                                   data-target="#detailModal{{ $a->id_aspirasi }}">
                                   Selengkapnya
                                </a>
                            @endif
                        </p>
                    </div>

                    {{-- FEEDBACK RINGKAS --}}
                    @if($a->feedback->count() > 0)
                    <div class="border-top pt-2">
                        <small class="text-muted font-weight-bold">Tanggapan Admin:</small>
                        <ul class="mb-0 pl-3">
                            @foreach ($a->feedback as $f)
                                <li>
                                    {{ Str::limit($f->isi, 80) }}
                                    <small class="text-secondary">
                                        ({{ \Carbon\Carbon::parse($f->created_at)->locale('id')->translatedFormat('d F Y') }})
                                    </small>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- MODAL DETAIL --}}
        <div class="modal fade" id="detailModal{{ $a->id_aspirasi }}">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5>Detail Aspirasi</h5>
                        <button class="close text-white" data-dismiss="modal">×</button>
                    </div>
                    <div class="modal-body">
                        {{ $a->input->keterangan }}
                    </div>
                </div>
            </div>
        </div>

        @endforeach
    </div>

    @else
        <div class="text-center py-5">
            <h4>Belum ada aspirasi</h4>
        </div>
    @endif

</div>
@endsection
