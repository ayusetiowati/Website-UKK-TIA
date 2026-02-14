@extends('admin.layout.app')

@section('title','Data Siswa')

@section('content')

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">

            {{-- Header --}}
            <div class="card-body d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Data Siswa</h4>

                {{-- Tombol --}}
                <div class="d-flex align-items-center">
                    <button class="btn btn-success btn-sm rounded me-3"
                            data-bs-toggle="modal"
                            data-bs-target="#importSiswaModal">
                        Import
                    </button>

                    <button class="btn btn-primary btn-sm rounded"
                            data-bs-toggle="modal"
                            data-bs-target="#tambahSiswaModal">
                        Tambah Siswa
                    </button>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswas as $siswa)
                        <tr>
                            <td>{{ $siswa->nisn }}</td>
                            <td>{{ $siswa->nama }}</td>
                            <td>{{ $siswa->kelas }}</td>
                            <td>{{ $siswa->jurusan }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm rounded"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editSiswaModal{{ $siswa->nisn }}">
                                    Edit
                                </button>

                                <button class="btn btn-danger btn-sm rounded"
                                        data-bs-toggle="modal"
                                        data-bs-target="#hapusSiswaModal{{ $siswa->nisn }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editSiswaModal{{ $siswa->nisn }}" tabindex="-1">
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">

                                    <form action="{{ route('admin.siswa.update', $siswa->nisn) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Data Siswa</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">NISN</label>
                                                <input type="text" class="form-control"
                                                       value="{{ $siswa->nisn }}" readonly>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Nama</label>
                                                <input type="text" name="nama" class="form-control"
                                                       value="{{ $siswa->nama }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Kelas</label>
                                                <input type="text" name="kelas" class="form-control"
                                                       value="{{ $siswa->kelas }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Jurusan</label>
                                                <input type="text" name="jurusan" class="form-control"
                                                       value="{{ $siswa->jurusan }}" required>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-primary">Update</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Batal
                                            </button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- MODAL HAPUS --}}
                        <div class="modal fade" id="hapusSiswaModal{{ $siswa->nisn }}" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">

                                    <form action="{{ route('admin.siswa.destroy', $siswa->nisn) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Hapus Data</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body text-center">
                                            Yakin ingin menghapus siswa<br>
                                            <strong>{{ $siswa->nama }}</strong>?
                                        </div>

                                        <div class="modal-footer justify-content-center">
                                            <button class="btn btn-danger">Hapus</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Batal
                                            </button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambahSiswaModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <form action="{{ route('admin.siswa.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">NISN</label>
                        <input type="text" name="nisn" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    {{-- ⬇️ DIUBAH JADI DROPDOWN --}}
                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas" class="form-control" required>
                            <option value="">-- Pilih Kelas --</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                        </select>
                    </div>

                    {{-- ⬇️ DIUBAH JADI DROPDOWN --}}
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan" class="form-control" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="REKAYASA PERANGKAT LUNAK">REKAYASA PERANGKAT LUNAK</option>
                            <option value="FARMASI KLINIS DAN KOMUNITAS">FARMASI KLINIS DAN KOMUNITAS</option>
                            <option value="BISNIS DARING PEMASARAN">BISNIS DARING PEMASARAN</option>
                        </select>
                    </div>
                    <div class="form-check mb-3 ms-2">
                    <input class="form-check-input" type="checkbox" name="buat_user" id="buatUser">
                    <label class="form-check-label" for="buatUser">
                        Sekalian tambahkan sebagai pengguna
                    </label>
                </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- MODAL IMPORT --}}
<div class="modal fade" id="importSiswaModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

           <form action="{{ route('admin.siswa.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Import Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">File Excel / CSV</label>
                        <input type="file" name="file" class="form-control"
                               accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">
                            Format: NISN | Nama | Kelas | Jurusan
                        </small>
                    </div>
                    <div class="form-check mb-3 ms-2">
                    <input class="form-check-input" type="checkbox" name="buat_user_import" id="buatUserImport">
                    <label class="form-check-label" for="buatUserImport">
                        Sekalian tambahkan sebagai pengguna
                    </label>
                </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Import</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
