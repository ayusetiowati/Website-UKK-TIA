@extends('admin.layout.app')

@section('title', 'Laporan Aspirasi')

@section('content')
<link rel="stylesheet" href="{{ asset('asset/css/laporan.css') }}">

<style>
    .aspirasi-card {
        border-radius: 12px;
        cursor: pointer;
        transition: 0.2s;
    }
    .aspirasi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,.08);
    }
    .section-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .divider {
        border-top: 1px solid #e5e7eb;
        margin: 14px 0;
    }
    .feedback-item {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 8px;
        font-size: 13px;
        margin-bottom: 6px;
    }
    .info-badge {
        background: #e7f1ff;
        border: 1px solid #cfe2ff;
        border-radius: 8px;
        padding: 8px;
        font-size: 13px;
    }
</style>

<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Aspirasi</h1>

        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">
                Total: <strong>{{ $aspirasi->count() }}</strong> aspirasi
            </span>

            <a href="{{ route('admin.laporan.export.pdf') }}"
               class="btn btn-danger btn-sm shadow">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- LIST --}}
    <div class="row g-4">
        @foreach ($aspirasi as $a)
        <div class="col-xl-4 col-lg-6 col-md-6">

            <div class="card shadow-sm aspirasi-card h-100"
                data-bs-toggle="modal"
                data-bs-target="#detailModal"

                data-nama="{{ $a->input->siswa->nama ?? 'Anonim' }}"
                data-kategori="{{ $a->kategori->nama_kategori }}"
                data-status="{{ ucfirst($a->status) }}"
                data-tanggal="{{ \Carbon\Carbon::parse($a->input->tanggal_input)->translatedFormat('d F Y') }}"
                data-lokasi="{{ $a->input->lokasi ?? '-' }}"
                data-aspirasi="{{ $a->input->keterangan }}"
                data-tanggapan="{{ $a->feedback->pluck('isi')->implode('||') }}"
            >

                <div class="card-body d-flex flex-column">

                    {{-- HEADER --}}
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="text-primary fw-bold text-uppercase">
                            {{ $a->kategori->nama_kategori }}
                        </small>

                        <span class="badge 
                            {{ $a->status == 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ ucfirst($a->status) }}
                        </span>
                    </div>

                    <div class="fw-bold text-gray-800 mb-2">
                        {{ $a->input->siswa->nama ?? 'Anonim' }}
                    </div>

                    {{-- INFO --}}
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="info-badge">
                                <strong>Tanggal</strong><br>
                                {{ \Carbon\Carbon::parse($a->input->tanggal_input)->translatedFormat('d F Y') }}
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <div class="info-badge">
                                <strong>Lokasi</strong><br>
                                {{ $a->input->lokasi ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="divider"></div>

                    {{-- ASPIRASI --}}
                    <div class="section-title">Aspirasi</div>
                    <div class="mb-2">
                        {{ Str::limit($a->input->keterangan, 90) }}
                    </div>

                    <div class="divider"></div>

                    {{-- TANGGAPAN --}}
                    <div class="mt-auto">
                        <div class="section-title text-success">Tanggapan Admin</div>

                        @if ($a->feedback->count())
                            @if ($a->status == 'selesai')
                                @foreach ($a->feedback as $f)
                                    <div class="feedback-item">
                                        {{ $f->isi }}
                                    </div>
                                @endforeach
                            @else
                                <div class="feedback-item">
                                    {{ Str::limit($a->feedback->first()->isi, 70) }}
                                </div>
                            @endif
                        @else
                            <div class="text-muted fst-italic">
                                Belum ada tanggapan
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Aspirasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p><strong>Nama:</strong> <span id="mNama"></span></p>
                <p><strong>Kategori:</strong> <span id="mKategori"></span></p>
                <p><strong>Status:</strong> <span id="mStatus"></span></p>
                <p><strong>Tanggal:</strong> <span id="mTanggal"></span></p>
                <p><strong>Lokasi:</strong> <span id="mLokasi"></span></p>

                <div class="divider"></div>

                <p><strong>Aspirasi:</strong></p>
                <p id="mAspirasi"></p>

                <div class="divider"></div>

                <p><strong>Tanggapan Admin:</strong></p>
                <div id="mTanggapan"></div>
            </div>
        </div>
    </div>
</div>

{{-- JS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.aspirasi-card').forEach(card => {
        card.addEventListener('click', () => {

            mNama.textContent     = card.dataset.nama
            mKategori.textContent = card.dataset.kategori
            mStatus.textContent   = card.dataset.status
            mTanggal.textContent  = card.dataset.tanggal
            mLokasi.textContent   = card.dataset.lokasi
            mAspirasi.textContent = card.dataset.aspirasi

            const box = document.getElementById('mTanggapan')
            box.innerHTML = ''

            if (card.dataset.tanggapan) {
                card.dataset.tanggapan.split('||').forEach(t => {
                    box.innerHTML += `<div class="feedback-item">${t}</div>`
                })
            } else {
                box.innerHTML = '<i class="text-muted">Belum ada tanggapan</i>'
            }
        })
    })
})
</script>

@endsection
