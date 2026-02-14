@extends('admin.layout.app')

@section('title', $mode === 'histori' ? 'Histori Aspirasi' : ($mode === 'umpan-balik' ? 'Umpan Balik Aspirasi' : 'List Aspirasi'))

@section('content')

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">
                    {{ $mode === 'histori' ? 'Histori Aspirasi' : ($mode === 'umpan-balik' ? 'Umpan Balik Aspirasi' : 'List Aspirasi') }}
                </h4>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th width="240">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasi as $a)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $a->input->siswa->nama ?? '-' }}</td>
                            <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $a->input->lokasi ?? '-' }}</td>

                            {{-- TANGGAL FORMAT INDONESIA --}}
                            <td>
                                {{ $a->input->tanggal_input
                                    ? \Carbon\Carbon::parse($a->input->tanggal_input)->translatedFormat('j F Y')
                                    : '-' }}
                            </td>

                            <td style="white-space: pre-wrap; max-width: 250px;">
                                {{ $a->input->keterangan ?? '-' }}
                            </td>
                            <td>
                                <span class="badge
                                    {{ $a->status == 'menunggu' ? 'bg-warning' : ($a->status == 'proses' ? 'bg-info' : 'bg-success') }}">
                                    {{ ucfirst($a->status) }}
                                </span>
                            </td>
                            <td>

                                {{-- DETAIL --}}
                                <button class="btn btn-secondary btn-sm mb-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDetail"
                                    data-mode="{{ $mode }}"
                                    data-nama="{{ $a->input->siswa->nama ?? '-' }}"
                                    data-kategori="{{ $a->kategori->nama_kategori ?? '-' }}"
                                    data-lokasi="{{ $a->input->lokasi ?? '-' }}"
                                    data-status="{{ $a->status }}"
                                    data-keterangan="{{ $a->input->keterangan ?? '-' }}"
                                    data-tanggal="{{ $a->input->tanggal_input
                                        ? \Carbon\Carbon::parse($a->input->tanggal_input)->translatedFormat('j F Y')
                                        : '-' }}"
                                    data-feedbacks='@json($a->feedback)'>
                                    Detail
                                </button>

                                {{-- UMPAN BALIK --}}
                                @if($mode !== 'histori')
                                <button class="btn btn-info btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalFeedback"
                                    data-id="{{ $a->id_aspirasi }}"
                                    data-nama="{{ $a->input->siswa->nama ?? '-' }}"
                                    data-kategori="{{ $a->kategori->nama_kategori ?? '-' }}"
                                    data-lokasi="{{ $a->input->lokasi ?? '-' }}"
                                    data-status="{{ $a->status }}"
                                    data-keterangan="{{ $a->input->keterangan ?? '-' }}"
                                    data-tanggal="{{ $a->input->tanggal_input
                                        ? \Carbon\Carbon::parse($a->input->tanggal_input)->translatedFormat('j F Y')
                                        : '-' }}"
                                    data-feedbacks='@json($a->feedback)'
                                    data-mode="{{ $mode }}">
                                    Umpan Balik
                                </button>
                                @endif

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada aspirasi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL DETAIL ================= --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Aspirasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <dl class="row mb-3">
                    <dt class="col-sm-3">Nama Siswa</dt><dd class="col-sm-9" id="dNama"></dd>
                    <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9" id="dKategori"></dd>
                    <dt class="col-sm-3">Lokasi</dt><dd class="col-sm-9" id="dLokasi"></dd>
                    <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9" id="dTanggal"></dd>
                    <dt class="col-sm-3">Status</dt><dd class="col-sm-9" id="dStatus"></dd>
                    <dt class="col-sm-3">Isi Aspirasi</dt><dd class="col-sm-9" id="dKeterangan" style="white-space: pre-wrap;"></dd>
                </dl>

                <h6 class="text-success">Histori Tanggapan Admin</h6>
                <div id="dHistoriFeedback"></div>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL UMPAN BALIK ================= --}}
<div class="modal fade" id="modalFeedback" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="formFeedback">
            @csrf
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header px-3 py-2">
                    <h6 class="modal-title text-dark fw-semibold mb-0">Umpan Balik</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-3">
                    <!-- Baris 1: Info Siswa, Kategori, Status (Grid 4-4-4) -->
                    <div class="row mb-3">
                        <div class="col-4">
                            <div class="border rounded p-2">
                                <div class="text-muted x-small mb-1">Siswa</div>
                                <div class="fw-medium small" id="fNama">-</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-2">
                                <div class="text-muted x-small mb-1">Kategori</div>
                                <div class="fw-medium small" id="fKategori">-</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-2">
                                <div class="text-muted x-small mb-1">Status</div>
                                <div class="fw-medium small" id="fStatus">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 2: Lokasi & Tanggal (Grid 6-6) -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <div class="text-muted x-small mb-1">Lokasi</div>
                                <div class="fw-medium small" id="fLokasi">-</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <div class="text-muted x-small mb-1">Tanggal</div>
                                <div class="fw-medium small" id="fTanggal">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 3: Isi Aspirasi (Full width) -->
                    <div class="mb-3">
                        <div class="border rounded p-2">
                            <div class="text-muted x-small mb-1">Isi Aspirasi</div>
                            <div id="fKeterangan" class="p-2 bg-light rounded small" 
                                 style="white-space: pre-wrap; min-height: 60px; max-height: 80px; overflow-y: auto;">
                                -
                            </div>
                        </div>
                    </div>

                    <!-- Baris 4: Histori & Form (Grid 6-6) -->
                    <div class="row g-2">
                        <!-- Kolom Histori -->
                        <div class="col-6">
                            <div class="border rounded h-100 d-flex flex-column">
                                <div class="p-2 border-bottom">
                                    <div class="text-muted x-small mb-0">Histori</div>
                                </div>
                                <div id="fHistoriFeedback" class="p-2 flex-grow-1" 
                                     style="height: 150px; overflow-y: auto;">
                                    <div class="text-center py-3 text-muted">
                                        <small>Belum ada tanggapan</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kolom Form -->
                        <div class="col-6">
                            <div class="border rounded h-100 d-flex flex-column">
                                <div class="p-2 border-bottom">
                                    <div class="text-muted x-small mb-0">Tanggapan Baru</div>
                                </div>
                                <div class="p-2 flex-grow-1 d-flex flex-column">
                                    <!-- Status Options -->
                                    <div class="d-flex gap-1 mb-2">
                                        <div class="flex-fill">
                                            <input type="radio" name="status" value="proses" id="statusProses" class="btn-check">
                                            <label for="statusProses" class="btn btn-outline-warning w-100 py-1 btn-sm">
                                                Diproses
                                            </label>
                                        </div>
                                        <div class="flex-fill">
                                            <input type="radio" name="status" value="selesai" id="statusSelesai" class="btn-check">
                                            <label for="statusSelesai" class="btn btn-outline-success w-100 py-1 btn-sm">
                                                Selesai
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Textarea -->
                                    <div class="flex-grow-1 mb-2">
                                        <textarea name="umpanbalik" class="form-control form-control-sm h-100" 
                                                  placeholder="Tulis tanggapan..." 
                                                  style="resize: none;" required></textarea>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <button type="submit" class="btn btn-success w-100 py-2 btn-sm">
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer px-3 py-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    /* Ukuran kecil dan kompak */
    .modal-body {
        padding: 1rem !important;
    }
    
    .border {
        border: 1px solid #dee2e6 !important;
        border-radius: 4px !important;
    }
    
    .border-bottom {
        border-bottom: 1px solid #dee2e6 !important;
    }
    
    /* Typography kecil */
    .x-small {
        font-size: 0.7rem !important;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }
    
    .small {
        font-size: 0.85rem !important;
    }
    
    .btn-sm {
        font-size: 0.8rem !important;
        padding: 0.25rem 0.5rem !important;
    }
    
    /* Spacing minimal */
    .row {
        margin-left: -0.25rem !important;
        margin-right: -0.25rem !important;
    }
    
    .row > [class*="col-"] {
        padding-left: 0.25rem !important;
        padding-right: 0.25rem !important;
    }
    
    .mb-3 {
        margin-bottom: 0.75rem !important;
    }
    
    .gap-1 {
        gap: 0.25rem !important;
    }
    
    /* Padding minimal */
    .p-2 {
        padding: 0.5rem !important;
    }
    
    .p-3 {
        padding: 1rem !important;
    }
    
    .py-2 {
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
    }
    
    /* Tombol styling */
    .btn {
        border-radius: 3px;
    }
    
    .btn-success {
        background-color: #198754;
        border-color: #198754;
    }
    
    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }
    
    /* Custom scrollbar */
    #fHistoriFeedback::-webkit-scrollbar,
    #fKeterangan::-webkit-scrollbar {
        width: 3px;
    }
    
    #fHistoriFeedback::-webkit-scrollbar-track,
    #fKeterangan::-webkit-scrollbar-track {
        background: #f8f9fa;
    }
    
    #fHistoriFeedback::-webkit-scrollbar-thumb,
    #fKeterangan::-webkit-scrollbar-thumb {
        background: #ced4da;
        border-radius: 1.5px;
    }
    
    /* Textarea styling */
    textarea.form-control-sm {
        min-height: 80px;
        border-radius: 3px;
        font-size: 0.8rem !important;
    }
    
    /* Flex utilities */
    .flex-grow-1 {
        flex-grow: 1 !important;
    }
    
    .h-100 {
        height: 100% !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .modal-body {
            padding: 0.75rem !important;
        }
        
        .row > [class*="col-"] {
            margin-bottom: 0.25rem;
        }
        
        .col-4, .col-6 {
            width: 100% !important;
        }
    }
</style>

{{-- ================= JS ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // MODAL DETAIL
    modalDetail.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const feedbacks = JSON.parse(btn.dataset.feedbacks || '[]');

        dNama.textContent = btn.dataset.nama;
        dKategori.textContent = btn.dataset.kategori;
        dLokasi.textContent = btn.dataset.lokasi;
        dTanggal.textContent = btn.dataset.tanggal;
        dStatus.textContent = btn.dataset.status;
        dKeterangan.textContent = btn.dataset.keterangan;

        const box = document.getElementById('dHistoriFeedback');
        box.innerHTML = '';
        if (!feedbacks.length) {
            box.innerHTML = `<p class="text-muted fst-italic">Belum ada tanggapan admin</p>`;
        } else {
            feedbacks.forEach(fb => {
                box.innerHTML += `
                    <div class="border rounded p-2 mb-2">
                        ${fb.isi}
                        <div class="text-muted small mt-1">
                            ${new Date(fb.created_at).toLocaleString()}
                        </div>
                    </div>`;
            });
        }
    });

    // MODAL UMPAN BALIK
    modalFeedback.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const feedbacks = JSON.parse(btn.dataset.feedbacks || '[]');
        const mode = btn.dataset.mode;

        fNama.textContent = btn.dataset.nama;
        fKategori.textContent = btn.dataset.kategori;
        fLokasi.textContent = btn.dataset.lokasi;
        fTanggal.textContent = btn.dataset.tanggal;
        fStatus.textContent = btn.dataset.status;
        fKeterangan.textContent = btn.dataset.keterangan;

        const box = document.getElementById('fHistoriFeedback');
        box.innerHTML = '';
        if (!feedbacks.length) {
            box.innerHTML = `<p class="text-muted fst-italic">Belum ada tanggapan admin</p>`;
        } else {
            feedbacks.forEach(fb => {
                box.innerHTML += `
                    <div class="border rounded p-2 mb-2">
                        ${fb.isi}
                        <div class="text-muted small mt-1">
                            ${new Date(fb.created_at).toLocaleString()}
                        </div>
                    </div>`;
            });
        }

        const feedbackWrapper = modalFeedback.querySelector('.feedback-input-wrapper');
        feedbackWrapper.style.display = mode === 'histori' ? 'none' : 'block';

        formFeedback.action = `/admin/aspirasi/${btn.dataset.id}/feedback`;
    });

});
</script>

@endsection
