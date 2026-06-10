@extends('layouts.app')
@section('title', 'Produk')
@section('page-title', 'Data Produk')

@section('content')
<div class="card-custom"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5><i class="fas fa-box text-primary me-2"></i>Daftar Produk</h5>
        <div class="d-flex gap-2">
            {{-- <button class="btn btn-outline-success btn-sm" onclick="exportExcel()"><i class="fas fa-file-excel me-1"></i>Export</button> --}}
            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i>Tambah</button>
        </div>
    </div>
    <input type="text" class="form-control mb-3" id="search" placeholder="🔍 Cari produk..." onkeyup="filterTable()">
    <div class="table-responsive">
        <table class="table-custom" id="productTable">
            <thead><tr><th>#</th><th>Produk</th><th>Kategori</th><th>Barcode</th><th>Beli</th><th>Jual</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($products as $i => $p)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><strong>{{ $p->product_name }}</strong></td>
                        <td>{{ $p->category->category_name }}</td>
                        <td>{{ $p->barcode ?? '-' }}</td>
                        <td>Rp {{ number_format($p->buy_price, 0, ',', '.') }}</td>
                        <td style="color:var(--primary); font-weight:600;">Rp {{ number_format($p->sell_price, 0, ',', '.') }}</td>
                        <td>
                            @if($p->stock <= 5) <span class="badge bg-danger">{{ $p->stock }}</span>
                            @elseif($p->stock <= 20) <span class="badge bg-warning">{{ $p->stock }}</span>
                            @else <span class="badge bg-success">{{ $p->stock }}</span> @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick='editProd(@json($p))'><i class="fas fa-edit"></i></button>
                            <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada</td></tr> @endforelse
            </tbody>
        </table>
    </div>
</div></div>

<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content" style="border-radius:16px;">
    <form action="{{ route('products.store') }}" method="POST">@csrf
        <div class="modal-header border-0"><h5 class="modal-title">Tambah Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><div class="row g-3">
            <div class="col-md-8"><label class="form-label">Nama *</label><input type="text" class="form-control" name="product_name" required></div>
            <div class="col-md-4"><label class="form-label">Barcode</label><input type="text" class="form-control" name="barcode"></div>
            <div class="col-md-6"><label class="form-label">Kategori *</label><select class="form-select" name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->category_name }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Stok *</label><input type="number" class="form-control" name="stock" min="0" required value="0"></div>
            <div class="col-md-6"><label class="form-label">Harga Beli *</label><input type="number" class="form-control" name="buy_price" min="0" required value="0"></div>
            <div class="col-md-6"><label class="form-label">Harga Jual *</label><input type="number" class="form-control" name="sell_price" min="0" required value="0"></div>
        </div></div>
        <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary-custom">Simpan</button></div>
    </form>
</div></div></div>

<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content" style="border-radius:16px;">
    <form id="editForm" method="POST">@csrf @method('PUT')
        <div class="modal-header border-0"><h5 class="modal-title">Edit Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><div class="row g-3">
            <div class="col-md-8"><label class="form-label">Nama *</label><input type="text" class="form-control" id="eName" name="product_name" required></div>
            <div class="col-md-4"><label class="form-label">Barcode</label><input type="text" class="form-control" id="eBarcode" name="barcode"></div>
            <div class="col-md-6"><label class="form-label">Kategori *</label><select class="form-select" id="eCat" name="category_id" required></select></div>
            <div class="col-md-6"><label class="form-label">Stok *</label><input type="number" class="form-control" id="eStock" name="stock" min="0" required></div>
            <div class="col-md-6"><label class="form-label">Harga Beli *</label><input type="number" class="form-control" id="eBuy" name="buy_price" min="0" required></div>
            <div class="col-md-6"><label class="form-label">Harga Jual *</label><input type="number" class="form-control" id="eSell" name="sell_price" min="0" required></div>
        </div></div>
        <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary-custom">Update</button></div>
    </form>
</div></div></div>
@endsection

@push('scripts')
<script>
const cats = @json($categories);
function editProd(p) {
    document.getElementById('editForm').action = '/products/' + p.id;
    document.getElementById('eName').value = p.product_name;
    document.getElementById('eBarcode').value = p.barcode || '';
    document.getElementById('eStock').value = p.stock;
    document.getElementById('eBuy').value = p.buy_price;
    document.getElementById('eSell').value = p.sell_price;
    const sel = document.getElementById('eCat');
    sel.innerHTML = cats.map(c => `<option value="${c.id}" ${c.id==p.category_id?'selected':''}>${c.category_name}</option>`).join('');
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
function filterTable() {
    const q = document.getElementById('search').value.toLowerCase();
    document.querySelectorAll('#productTable tbody tr').forEach(r => r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none');
}
// function exportExcel() {
//     const t = document.getElementById('productTable').cloneNode(true);
//     t.querySelectorAll('th:last-child, td:last-child').forEach(e => e.remove());
//     const html = '<html><head><meta charset="UTF-8"></head><body><h2>Data Produk</h2>' + t.outerHTML + '</body></html>';
//     const blob = new Blob([html], {type:'application/vnd.ms-excel'});
//     const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'produk_' + Date.now() + '.xls'; a.click();
// }
</script>
@endpush