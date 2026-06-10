@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-custom"><div class="card-body">
            <div class="stat-card">
                <div class="stat-icon primary"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-content">
                    <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <p>Omset Bulan Ini</p>
                </div>
            </div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-custom"><div class="card-body">
            <div class="stat-card">
                <div class="stat-icon success"><i class="fas fa-chart-line"></i></div>
                <div class="stat-content">
                    <h3>Rp {{ number_format($totalProfit, 0, ',', '.') }}</h3>
                    <p>Keuntungan Bersih</p>
                </div>
            </div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-custom"><div class="card-body">
            <div class="stat-card">
                <div class="stat-icon info"><i class="fas fa-box"></i></div>
                <div class="stat-content">
                    <h3>{{ $totalProducts }}</h3>
                    <p>Total Produk</p>
                </div>
            </div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-custom"><div class="card-body">
            <div class="stat-card">
                <div class="stat-icon warning"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-content">
                    <h3>{{ $todayTransactions }}</h3>
                    <p>Transaksi Hari Ini</p>
                </div>
            </div>
        </div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card-custom"><div class="card-body">
            <h5 class="mb-3"><i class="fas fa-chart-area text-primary me-2"></i>Tren Penjualan</h5>
            <div style="height:300px;"><canvas id="salesChart"></canvas></div>
        </div></div>
    </div>
    <div class="col-xl-4">
        <div class="card-custom"><div class="card-body">
            <h5 class="mb-3"><i class="fas fa-clock text-primary me-2"></i>Transaksi Terbaru</h5>
            <div style="max-height:280px; overflow-y:auto;">
                @forelse($transactions as $trx)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div style="font-weight:500; font-size:0.85rem;">{{ $trx->transaction_code }}</div>
                            <small class="text-muted">{{ $trx->user->name }} • {{ $trx->transaction_date->format('d/m H:i') }}</small>
                        </div>
                        <div style="font-weight:600; color:var(--primary);">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</div>
                    </div>
                @empty
                    <p class="text-muted text-center py-3">Belum ada transaksi</p>
                @endforelse
            </div>
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const sales = @json($monthlySales);
    const ctx = document.getElementById('salesChart').getContext('2d');
    const grad = ctx.createLinearGradient(0,0,0,300);
    grad.addColorStop(0,'rgba(59,130,246,0.3)');
    grad.addColorStop(1,'rgba(59,130,246,0.01)');
    new Chart(ctx, {
        type:'line',
        data:{
            labels: sales.map(i => { const d=new Date(i.date); return d.getDate()+'/'+(d.getMonth()+1); }),
            datasets:[{ label:'Penjualan', data:sales.map(i=>parseFloat(i.total)), borderColor:'#3b82f6', backgroundColor:grad, borderWidth:2.5, fill:true, tension:0.4, pointRadius:4 }]
        },
        options:{
            responsive:true, maintainAspectRatio:false,
            plugins:{ legend:{display:false} },
            scales:{
                x:{ grid:{display:false} },
                y:{ grid:{color:'rgba(0,0,0,0.05)'}, ticks:{ callback:v => v>=1000000?'Rp '+(v/1000000).toFixed(1)+'jt':'Rp '+(v/1000).toFixed(0)+'rb' } }
            }
        }
    });
</script>
@endpush