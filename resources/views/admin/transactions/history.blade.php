@extends('layouts.app')
@section('title', 'Riwayat')
@section('page-title', 'Riwayat Transaksi')

@section('content')
<div class="card-custom"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5><i class="fas fa-receipt text-primary me-2"></i>Riwayat Transaksi</h5>
        <div class="d-flex gap-2">
            {{-- <button class="btn btn-outline-success btn-sm" onclick="exportExcel()"><i class="fas fa-file-excel me-1"></i>Excel</button> --}}
            {{-- <button class="btn btn-outline-primary btn-sm" onclick="exportWord()"><i class="fas fa-file-word me-1"></i>Word</button> --}}
        </div>
    </div>
    <div class="table-responsive">
        <table class="table-custom" id="trxTable">
            <thead><tr>
                <th>Kode</th>
                @if(auth()->user()->role === 'admin') <th>Kasir</th> @endif
                <th>Tanggal</th><th>Item</th><th>Total</th><th>Bayar</th><th>Kembali</th><th>Detail</th>
            </tr></thead>
            <tbody>
                @forelse($transactions as $t)
                    <tr>
                        <td><strong>{{ $t->transaction_code }}</strong></td>
                        @if(auth()->user()->role === 'admin') <td>{{ $t->user->name }}</td> @endif
                        <td>{{ $t->transaction_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $t->details->count() }} item</td>
                        <td style="color:var(--primary); font-weight:600;">Rp {{ number_format($t->total_price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($t->total_paid, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($t->total_return, 0, ',', '.') }}</td>
                        <td><button class="btn btn-sm btn-outline-info" onclick='viewDetail(@json($t))'><i class="fas fa-eye"></i></button></td>
                    </tr>
                @empty <tr><td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" class="text-center py-4 text-muted">Belum ada transaksi</td></tr> @endforelse
            </tbody>
        </table>
    </div>
</div></div>

<div class="modal fade" id="detailModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content" style="border-radius:16px;">
    <div class="modal-header border-0"><h5 class="modal-title">Detail Transaksi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body" id="detailBody"></div>
</div></div></div>
@endsection

@push('scripts')
<script>
function viewDetail(t) {
    let html = `<div class="row mb-3">
        <div class="col-md-6"><p><strong>Kode:</strong> ${t.transaction_code}</p><p><strong>Kasir:</strong> ${t.user.name}</p></div>
        <div class="col-md-6"><p><strong>Tanggal:</strong> ${new Date(t.transaction_date).toLocaleString('id-ID')}</p></div>
    </div>
    <table class="table-custom"><thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>`;
    t.details.forEach(d => {
        html += `<tr><td>${d.product.product_name}</td><td>${d.quantity}</td><td>Rp ${parseFloat(d.price).toLocaleString('id-ID')}</td><td><strong>Rp ${parseFloat(d.subtotal).toLocaleString('id-ID')}</strong></td></tr>`;
    });
    html += `</tbody></table><div class="text-end mt-3">
        <h5 style="color:var(--primary);">Total: Rp ${parseFloat(t.total_price).toLocaleString('id-ID')}</h5>
        <p>Bayar: Rp ${parseFloat(t.total_paid).toLocaleString('id-ID')}</p>
        <p>Kembali: <strong>Rp ${parseFloat(t.total_return).toLocaleString('id-ID')}</strong></p>
    </div>`;
    document.getElementById('detailBody').innerHTML = html;
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}

// function exportExcel() {
//     const t = document.getElementById('trxTable').cloneNode(true);
//     t.querySelectorAll('th:last-child, td:last-child').forEach(e => e.remove());
//     const html = '<html><head><meta charset="UTF-8"></head><body><h2>Laporan Transaksi</h2>' + t.outerHTML + '</body></html>';
//     const blob = new Blob([html], {type:'application/vnd.ms-excel'});
//     const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'transaksi_' + Date.now() + '.xls'; a.click();
// }

// function exportWord() {
//     const t = document.getElementById('trxTable').cloneNode(true);
//     t.querySelectorAll('th:last-child, td:last-child').forEach(e => e.remove());
//     const html = '<html><head><meta charset="UTF-8"></head><body><h2>Laporan Transaksi</h2>' + t.outerHTML + '</body></html>';
//     const blob = new Blob(['\ufeff', html], {type:'application/msword'});
//     const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = 'transaksi_' + Date.now() + '.doc'; a.click();
// }
</script>
@endpush