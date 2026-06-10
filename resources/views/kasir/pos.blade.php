@extends('layouts.app')
@section('title', 'Kasir POS')
@section('page-title', 'Kasir - Point of Sale')

@push('styles')
<style>
    .pos-container { display:grid; grid-template-columns:1fr 400px; gap:1.5rem; height:calc(100vh - 140px); }
    .product-panel { display:flex; flex-direction:column; overflow:hidden; }
    .product-search { padding:1rem; background:white; border-radius:var(--radius); border:1px solid var(--border-color); margin-bottom:1rem; }
    .product-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(160px, 1fr)); gap:1rem; overflow-y:auto; padding:0.5rem; flex:1; }
    .product-card { background:white; border-radius:12px; border:1px solid var(--border-color); padding:1rem; cursor:pointer; transition:all 0.2s; text-align:center; }
    .product-card:hover { border-color:var(--primary); transform:translateY(-2px); box-shadow:var(--shadow-md); }
    .product-card .icon { width:50px; height:50px; background:var(--primary-bg); border-radius:12px; display:flex; align-items:center; justify-content:center; margin:0 auto 0.75rem; color:var(--primary); font-size:1.3rem; }
    .product-card .name { font-weight:600; font-size:0.85rem; margin-bottom:0.25rem; }
    .product-card .price { font-weight:700; color:var(--primary); font-size:0.95rem; }
    .product-card .stock { font-size:0.75rem; color:var(--text-muted); }
    .cart-panel { display:flex; flex-direction:column; background:white; border-radius:var(--radius); border:1px solid var(--border-color); overflow:hidden; }
    .cart-header { padding:1.25rem; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center; }
    .cart-header h5 { font-weight:600; margin:0; }
    .cart-items { flex:1; overflow-y:auto; padding:1rem; }
    .cart-item { display:flex; align-items:center; gap:0.75rem; padding:0.75rem; border-radius:10px; margin-bottom:0.5rem; background:var(--bg-light); }
    .cart-item-info { flex:1; }
    .cart-item-name { font-weight:600; font-size:0.85rem; }
    .cart-item-price { font-size:0.75rem; color:var(--text-muted); }
    .cart-item-controls { display:flex; align-items:center; gap:0.5rem; }
    .qty-btn { width:28px; height:28px; border-radius:50%; border:1px solid var(--border-color); background:white; cursor:pointer; display:flex; align-items:center; justify-content:center; }
    .qty-btn:hover { background:var(--primary); color:white; border-color:var(--primary); }
    .qty-display { font-weight:700; min-width:24px; text-align:center; }
    .cart-item-subtotal { font-weight:700; color:var(--primary); min-width:80px; text-align:right; }
    .cart-item-remove { color:#ef4444; cursor:pointer; padding:4px; }
    .cart-footer { padding:1.25rem; border-top:1px solid var(--border-color); background:var(--bg-light); }
    .cart-summary-row { display:flex; justify-content:space-between; margin-bottom:0.5rem; }
    .cart-summary-row.total { font-size:1.1rem; font-weight:700; color:var(--primary); padding-top:0.5rem; border-top:2px solid var(--border-color); }
    .payment-section { margin-top:1rem; padding-top:1rem; border-top:1px solid var(--border-color); }
    .payment-input { font-size:1.1rem; font-weight:600; text-align:right; }
    .change-display { background:linear-gradient(135deg,var(--primary),var(--primary-light)); color:white; padding:0.75rem; border-radius:10px; text-align:center; margin-top:0.75rem; }
    .change-display .label { font-size:0.75rem; opacity:0.8; }
    .change-display .amount { font-size:1.3rem; font-weight:700; }
    .btn-checkout { width:100%; padding:0.9rem; background:linear-gradient(135deg,var(--primary),var(--primary-light)); border:none; color:white; font-weight:700; border-radius:12px; margin-top:1rem; }
    .btn-checkout:disabled { opacity:0.5; cursor:not-allowed; }
    .empty-cart { text-align:center; padding:3rem 1rem; color:var(--text-muted); }
    @media print { body * { visibility:hidden; } #receipt-print, #receipt-print * { visibility:visible; } #receipt-print { position:absolute; left:0; top:0; width:100%; } }
    #receipt-print { display:none; font-family:'Courier New',monospace; max-width:300px; margin:0 auto; }
    @media (max-width:991px) { .pos-container { grid-template-columns:1fr; height:auto; } }
</style>
@endpush

@section('content')
<div class="pos-container">
    <div class="product-panel">
        <div class="product-search">
            <input type="text" class="form-control" id="search" placeholder="🔍 Cari produk...">
        </div>
        <div class="product-grid" id="grid">
            @foreach($products as $p)
                <div class="product-card" onclick="addToCart({{ $p->id }})" data-name="{{ strtolower($p->product_name) }}">
                    <div class="icon"><i class="fas fa-box"></i></div>
                    <div class="name">{{ $p->product_name }}</div>
                    <div class="price">Rp {{ number_format($p->sell_price, 0, ',', '.') }}</div>
                    <div class="stock">Stok: {{ $p->stock }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="cart-panel">
        <div class="cart-header">
            <h5><i class="fas fa-shopping-cart text-primary me-2"></i>Keranjang</h5>
            <button class="btn btn-sm btn-outline-danger" onclick="clearCart()" id="clearBtn" style="display:none;">Kosongkan</button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="empty-cart" id="emptyCart">
                <i class="fas fa-shopping-basket fa-3x"></i>
                <p class="mt-3">Keranjang kosong</p>
            </div>
        </div>
        <div class="cart-footer">
            <div class="cart-summary-row"><span>Item:</span><span id="totalItems">0</span></div>
            <div class="cart-summary-row total"><span>Total:</span><span id="grandTotal">Rp 0</span></div>
            <div class="payment-section">
                <label class="form-label">💵 Uang Bayar</label>
                <input type="text" class="form-control payment-input" id="payment" placeholder="0" oninput="calcChange()">
                <div class="change-display" id="changeBox" style="display:none;">
                    <div class="label">Kembalian</div>
                    <div class="amount" id="changeAmt">Rp 0</div>
                </div>
            </div>
            <button class="btn-checkout" id="checkoutBtn" onclick="checkout()" disabled>💳 Bayar Sekarang</button>
        </div>
    </div>
</div>

<div id="receipt-print">
    <div style="text-align:center; border-bottom:2px dashed #000; padding-bottom:10px; margin-bottom:10px;">
        <h3>DaoKasir Surgawi</h3>
        <p style="margin:0; font-size:0.8rem;">Jl. Surgawi No.1</p>
    </div>
    <div style="font-size:0.8rem;">
        <div>No: <span id="r-code"></span></div>
        <div>Kasir: <span id="r-cashier"></span></div>
        <div>Tgl: <span id="r-date"></span></div>
    </div>
    <div id="r-items" style="margin:10px 0;"></div>
    <div style="border-top:2px dashed #000; padding-top:10px;">
        <div style="display:flex; justify-content:space-between;"><span>Total:</span><span id="r-total"></span></div>
        <div style="display:flex; justify-content:space-between;"><span>Bayar:</span><span id="r-paid"></span></div>
        <div style="display:flex; justify-content:space-between; font-weight:bold; font-size:1.1rem; border-top:1px solid #000; padding-top:5px; margin-top:5px;"><span>Kembali:</span><span id="r-change"></span></div>
    </div>
    <div style="text-align:center; margin-top:15px; font-size:0.8rem;">--- Terima Kasih ---</div>
</div>
@endsection

@push('scripts')
<script>
let cart = [];
const products = @json($products);

document.getElementById('search').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(c => c.style.display = c.dataset.name.includes(q) ? '' : 'none');
});

function addToCart(pid) {
    const p = products.find(x => x.id === pid);
    if (!p) return;
    const ex = cart.find(i => i.product_id === pid);
    if (ex) {
        if (ex.quantity >= p.stock) return showToast('Stok tidak cukup!', 'danger');
        ex.quantity++; ex.subtotal = ex.quantity * p.sell_price;
    } else {
        if (p.stock <= 0) return showToast('Stok habis!', 'danger');
        cart.push({ product_id:p.id, product_name:p.product_name, price:parseFloat(p.sell_price), stock:p.stock, quantity:1, subtotal:parseFloat(p.sell_price) });
    }
    render();
}

function updateQty(pid, d) {
    const i = cart.find(x => x.product_id === pid);
    if (!i) return;
    const nq = i.quantity + d;
    if (nq <= 0) return removeFromCart(pid);
    if (nq > i.stock) return showToast('Stok tidak cukup!', 'danger');
    i.quantity = nq; i.subtotal = nq * i.price;
    render();
}

function removeFromCart(pid) { cart = cart.filter(i => i.product_id !== pid); render(); }
function clearCart() { if (confirm('Kosongkan keranjang?')) { cart = []; render(); } }

function render() {
    const c = document.getElementById('cartItems');
    const btn = document.getElementById('clearBtn');
    if (cart.length === 0) {
        c.innerHTML = '<div class="empty-cart"><i class="fas fa-shopping-basket fa-3x"></i><p class="mt-3">Keranjang kosong</p></div>';
        btn.style.display = 'none';
    } else {
        btn.style.display = 'inline-block';
        c.innerHTML = cart.map(i => `
            <div class="cart-item">
                <div class="cart-item-info">
                    <div class="cart-item-name">${i.product_name}</div>
                    <div class="cart-item-price">Rp ${i.price.toLocaleString('id-ID')}</div>
                </div>
                <div class="cart-item-controls">
                    <span class="qty-btn" onclick="updateQty(${i.product_id},-1)">−</span>
                    <span class="qty-display">${i.quantity}</span>
                    <span class="qty-btn" onclick="updateQty(${i.product_id},1)">+</span>
                </div>
                <div class="cart-item-subtotal">Rp ${i.subtotal.toLocaleString('id-ID')}</div>
                <span class="cart-item-remove" onclick="removeFromCart(${i.product_id})"><i class="fas fa-times"></i></span>
            </div>
        `).join('');
    }
    updateTotals();
}

function updateTotals() {
    document.getElementById('totalItems').textContent = cart.reduce((s,i) => s+i.quantity, 0);
    document.getElementById('grandTotal').textContent = 'Rp ' + cart.reduce((s,i) => s+i.subtotal, 0).toLocaleString('id-ID');
    calcChange();
}

function calcChange() {
    const total = cart.reduce((s,i) => s+i.subtotal, 0);
    const paid = parseInt(document.getElementById('payment').value.replace(/\D/g, '')) || 0;
    const box = document.getElementById('changeBox');
    const btn = document.getElementById('checkoutBtn');
    if (paid > 0 && total > 0) {
        const ch = paid - total;
        box.style.display = 'block';
        document.getElementById('changeAmt').textContent = ch >= 0 ? 'Rp ' + ch.toLocaleString('id-ID') : 'Kurang Rp ' + Math.abs(ch).toLocaleString('id-ID');
        btn.disabled = ch < 0 || cart.length === 0;
    } else { box.style.display = 'none'; btn.disabled = true; }
}

document.getElementById('payment').addEventListener('input', function() {
    const v = this.value.replace(/\D/g, '');
    this.value = v ? parseInt(v).toLocaleString('id-ID') : '';
});

function checkout() {
    if (cart.length === 0) return;
    const total = cart.reduce((s,i) => s+i.subtotal, 0);
    const paid = parseInt(document.getElementById('payment').value.replace(/\D/g, '')) || 0;
    if (paid < total) return showToast('Uang kurang!', 'danger');

    const btn = document.getElementById('checkoutBtn');
    btn.disabled = true; btn.innerHTML = 'Memproses...';

    fetch('{{ route("checkout") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json', 'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
        body:JSON.stringify({ cart_items:cart.map(i => ({product_id:i.product_id, quantity:i.quantity})), total_paid:paid })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showReceipt(d.transaction);
            cart = []; document.getElementById('payment').value = ''; render();
            showToast('Transaksi berhasil!', 'success');
            setTimeout(() => location.reload(), 2500);
        } else {
            showToast(d.message, 'danger');
            btn.disabled = false; btn.innerHTML = '💳 Bayar Sekarang';
        }
    });
}

function showReceipt(t) {
    document.getElementById('r-code').textContent = t.transaction_code;
    document.getElementById('r-cashier').textContent = t.user.name;
    document.getElementById('r-date').textContent = new Date(t.transaction_date).toLocaleString('id-ID');
    let html = '';
    t.details.forEach(d => {
        html += `<div style="margin-bottom:5px;"><div>${d.product.product_name}</div><div style="display:flex; justify-content:space-between; font-size:0.8rem;"><span>${d.quantity} x Rp ${parseFloat(d.price).toLocaleString('id-ID')}</span><span>Rp ${parseFloat(d.subtotal).toLocaleString('id-ID')}</span></div></div>`;
    });
    document.getElementById('r-items').innerHTML = html;
    document.getElementById('r-total').textContent = 'Rp ' + parseFloat(t.total_price).toLocaleString('id-ID');
    document.getElementById('r-paid').textContent = 'Rp ' + parseFloat(t.total_paid).toLocaleString('id-ID');
    document.getElementById('r-change').textContent = 'Rp ' + parseFloat(t.total_return).toLocaleString('id-ID');
    document.getElementById('receipt-print').style.display = 'block';
    setTimeout(() => { window.print(); document.getElementById('receipt-print').style.display = 'none'; }, 300);
}

function showToast(msg, type) {
    const t = document.createElement('div');
    t.style.cssText = `position:fixed; top:20px; right:20px; padding:12px 20px; border-radius:8px; color:white; font-weight:500; z-index:9999; background:${type==='success'?'#16a34a':'#ef4444'}`;
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3000);
}
</script>
@endpush