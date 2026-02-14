@extends('admin.layout.app')

@section('title', 'Data Pengguna')

@section('content')

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">

            <div class="card-body d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Daftar Pengguna</h4>
                <button class="btn btn-primary btn-sm rounded"
                        data-bs-toggle="modal"
                        data-bs-target="#tambahPenggunaModal">
                    Tambah Pengguna
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Username</th>
                            <th>Nama</th>
                            <th>Role</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->nisn }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->nama }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm rounded"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUser{{ $user->id_user }}">
                                    Edit
                                </button>
                                <button class="btn btn-danger btn-sm rounded"
                                        data-bs-toggle="modal"
                                        data-bs-target="#hapusUser{{ $user->id_user }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editUser{{ $user->id_user }}" tabindex="-1">
                            <div class="modal-dialog modal-md">
                                <div class="modal-content">
                                    <form action="{{ route('admin.pengguna.update', $user->id_user) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Pengguna</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Username</label>
                                                <input type="text" name="username" class="form-control"
                                                       value="{{ $user->username }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Password</label>
                                                <input type="password" name="password" class="form-control">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Nama</label>
                                                <input type="text" name="nama" class="form-control"
                                                       value="{{ $user->nama }}"
                                                       {{ $user->role === 'siswa' ? 'readonly' : '' }}>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Role</label>
                                                <select name="role" class="form-control" required>
                                                    <option value="siswa" {{ $user->role=='siswa'?'selected':'' }}>Siswa</option>
                                                    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                                                    <option value="kepsek" {{ $user->role=='kepsek'?'selected':'' }}>Kepsek</option>
                                                </select>
                                            </div>

                                            @if($user->role === 'siswa')
                                            <div class="mb-3">
                                                <label class="form-label">NISN</label>
                                                <select name="nisn" class="form-control">
                                                    @foreach($siswas as $siswa)
                                                        <option value="{{ $siswa->nisn }}"
                                                            {{ $user->nisn == $siswa->nisn ? 'selected' : '' }}>
                                                            {{ $siswa->nisn }} - {{ $siswa->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @endif
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- MODAL HAPUS --}}
                        <div class="modal fade" id="hapusUser{{ $user->id_user }}" tabindex="-1">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <form action="{{ route('admin.pengguna.destroy', $user->id_user) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Hapus Pengguna</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <p>Yakin hapus <strong>{{ $user->nama }}</strong>?</p>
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
                            <td colspan="6" class="text-center">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambahPenggunaModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <form action="{{ route('admin.pengguna.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" id="namaAuto" class="form-control" readonly required>

                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="roleSelect" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="siswa">Siswa</option>
                            <option value="admin">Admin</option>
                            <option value="kepsek">Kepsek</option>
                        </select>
                    </div>

                    <div class="mb-3" id="nisnWrapper" style="display:none">
                        <label class="form-label">NISN</label>
                        <select name="nisn" id="nisnSelect" class="form-control">
                            <option value="">-- Pilih NISN --</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->nisn }}" data-nama="{{ $siswa->nama }}">
                                    {{ $siswa->nisn }} - {{ $siswa->nama }}
                                </option>
                            @endforeach
                        </select>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const role = document.getElementById('roleSelect');
        const nisn = document.getElementById('nisnSelect');
        const wrap = document.getElementById('nisnWrapper');
        const nama = document.getElementById('namaAuto');

        role.addEventListener('change', function () {
            if (this.value === 'siswa') {
                wrap.style.display = 'block';
                nama.readOnly = true;
                nama.required = true;
                nama.value = '';
            } else {
                wrap.style.display = 'none';
                nama.readOnly = false;
                nama.required = true;
                nama.value = '';
            }
        });

        nisn.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            const namaSiswa = opt.getAttribute('data-nama');

            if (namaSiswa) {
                nama.value = namaSiswa;
            }
        });
    });
</script>
@endsection
