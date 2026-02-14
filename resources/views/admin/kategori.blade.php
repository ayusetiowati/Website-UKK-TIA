@extends('admin.layout.app')

@section('title', 'Data Kategori')

@section('content')

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">

            {{-- HEADER --}}
            <div class="card-body d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Daftar Kategori</h4>
                <button class="btn btn-primary btn-sm rounded"
                        data-bs-toggle="modal"
                        data-bs-target="#tambahKategoriModal">
                    Tambah Kategori
                </button>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategori as $kategori)
                        <tr>
                            <td>{{ $kategori->id }}</td>
                            <td>{{ $kategori->nama_kategori }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editKategori{{ $kategori->id }}">
                                    Edit
                                </button>

                                <button class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#hapusKategori{{ $kategori->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>

                        {{-- ================= MODAL EDIT ================= --}}
                        <div class="modal fade" id="editKategori{{ $kategori->id }}" tabindex="-1">
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">

                                    <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kategori</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Kategori</label>
                                                <input type="text"
                                                       name="nama_kategori"
                                                       class="form-control"
                                                       value="{{ $kategori->nama_kategori }}"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- ================= MODAL HAPUS ================= --}}
                        <div class="modal fade" id="hapusKategori{{ $kategori->id }}" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">

                                    <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Hapus Kategori</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body text-center">
                                            <p>Yakin ingin menghapus<br>
                                                <strong>{{ $kategori->nama_kategori }}</strong>?
                                            </p>
                                        </div>

                                        <div class="modal-footer justify-content-center">
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data kategori</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade" id="tambahKategoriModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text"
                               name="nama_kategori"
                               class="form-control"
                               placeholder="Masukkan nama kategori"
                               required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
