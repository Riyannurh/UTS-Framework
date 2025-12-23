@extends('back.layouts.app')

@section('title', 'Data Buku')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Data Buku</h5>
                    <a href="{{ route('buku.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>Tambah Buku
                    </a>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Judul Buku</th>
                                    <th>Tahun Terbit</th>
                                    <th>Penerbit</th>
                                    <th>Jumlah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bukus as $buku)
                                    <tr>
                                        <td>{{ $buku->id }}</td>
                                        <td>{{ $buku->judul_buku }}</td>
                                        <td>{{ $buku->tahun_terbit }}</td>
                                        <td>{{ $buku->penerbit }}</td>
                                        <td>{{ $buku->jumlah }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="ri-more-2-line"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <button type="button" class="dropdown-item"
                                                        onclick="editBuku({{ $buku->id }}, '{{ $buku->judul_buku }}', '{{ $buku->tahun_terbit }}', '{{ $buku->penerbit }}', '{{ $buku->jumlah }}')">
                                                        <i class="ri-pencil-line me-1"></i> Edit
                                                    </button>
                                                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                                            <i class="ri-delete-bin-7-line me-1"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data buku</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div class="modal fade" id="editBukuModal" tabindex="-1" aria-labelledby="editBukuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBukuModalLabel">Edit Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editBukuForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_judul_buku" class="form-label">Judul Buku</label>
                                    <input type="text" class="form-control" id="edit_judul_buku" name="judul_buku"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_tahun_terbit" class="form-label">Tahun Terbit</label>
                                    <input type="number" class="form-control" id="edit_tahun_terbit"
                                        name="tahun_terbit" min="1900" max="{{ date('Y') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_penerbit" class="form-label">Penerbit</label>
                                    <input type="text" class="form-control" id="edit_penerbit" name="penerbit"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_jumlah" class="form-label">Jumlah Buku</label>
                                    <input type="number" class="form-control" id="edit_jumlah" name="jumlah"
                                        min="0" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i>Update Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editBuku(id, judul, tahun, penerbit, jumlah) {
            document.getElementById('editBukuForm').action = '{{ url('buku') }}/' + id;
            document.getElementById('edit_judul_buku').value = judul;
            document.getElementById('edit_tahun_terbit').value = tahun;
            document.getElementById('edit_penerbit').value = penerbit;
            document.getElementById('edit_jumlah').value = jumlah;

            var editModal = new bootstrap.Modal(document.getElementById('editBukuModal'));
            editModal.show();
        }
    </script>
@endsection
