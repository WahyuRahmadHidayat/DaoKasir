@extends('layouts.app')
@section('title', 'Kategori')
@section('page-title', 'Kategori Produk')

@section('content')
<div class="card-custom"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5><i class="fas fa-tags text-primary me-2"></i>Daftar Kategori</h5>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i> Tambah</button>
    </div>
    <div class="table-responsive">
        <table class="table-custom">
            <thead><tr><th>#</th><th>Nama</th><th>Produk</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($categories as $i => $cat)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><strong>{{ $cat->category_name }}</strong></td>
                        <td><span class="badge bg-light text-dark">{{ $cat->products_count }} produk</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="editCat({{ $cat->id }}, '{{ $cat->category_name }}')"><i class="fas fa-edit"></i></button>
                            <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada</td></tr> @endforelse
            </tbody>
        </table>
    </div>
</div></div>

<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:16px;">
    <form action="{{ route('categories.store') }}" method="POST">@csrf
        <div class="modal-header border-0"><h5 class="modal-title">Tambah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="text" class="form-control" name="category_name" required placeholder="Nama kategori"></div>
        <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary-custom">Simpan</button></div>
    </form>
</div></div></div>

<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:16px;">
    <form id="editForm" method="POST">@csrf @method('PUT')
        <div class="modal-header border-0"><h5 class="modal-title">Edit Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="text" class="form-control" id="editName" name="category_name" required></div>
        <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary-custom">Update</button></div>
    </form>
</div></div></div>
@endsection

@push('scripts')
<script>
function editCat(id, name) {
    document.getElementById('editForm').action = '/categories/' + id;
    document.getElementById('editName').value = name;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush