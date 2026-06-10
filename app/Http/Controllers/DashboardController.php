<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Transaction::whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('total_price');

        $totalProfit = DB::table('transaction_details as td')
            ->join('transactions as t', 'td.transaction_id', '=', 't.id')
            ->join('products as p', 'td.product_id', '=', 'p.id')
            ->whereMonth('t.transaction_date', now()->month)
            ->whereYear('t.transaction_date', now()->year)
            ->select(DB::raw('SUM((td.price - p.buy_price) * td.quantity) as total_profit'))
            ->value('total_profit') ?? 0;

        $totalProducts = Product::count();
        $todayTransactions = Transaction::whereDate('transaction_date', today())->count();

        $monthlySales = Transaction::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('SUM(total_price) as total')
            )
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->groupBy('date')->orderBy('date')->get();

        $transactions = Transaction::with('user', 'details.product')
            ->orderBy('created_at', 'desc')->limit(10)->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 'totalProfit', 'totalProducts',
            'todayTransactions', 'monthlySales', 'transactions'
        ));
    }
}