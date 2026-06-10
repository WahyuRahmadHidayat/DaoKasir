<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function pos()
    {
        $products = Product::with('category')->where('stock', '>', 0)->get();
        return view('kasir.pos', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cart_items' => 'required|array|min:1',
            'cart_items.*.product_id' => 'required|exists:products,id',
            'cart_items.*.quantity' => 'required|integer|min:1',
            'total_paid' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $cartItems = [];

            foreach ($request->cart_items as $item) {
                $product = Product::findOrFail($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->product_name} tidak cukup!");
                }
                $subtotal = $product->sell_price * $item['quantity'];
                $totalPrice += $subtotal;
                $cartItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->sell_price,
                    'subtotal' => $subtotal,
                ];
            }

            if ($request->total_paid < $totalPrice) {
                throw new \Exception('Uang bayar kurang!');
            }

            $totalReturn = $request->total_paid - $totalPrice;

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'transaction_code' => Transaction::generateCode(),
                'total_price' => $totalPrice,
                'total_paid' => $request->total_paid,
                'total_return' => $totalReturn,
                'transaction_date' => now(),
            ]);

            foreach ($cartItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);
                Product::findOrFail($item['product_id'])->decrement('stock', $item['quantity']);
            }

            DB::commit();
            $transaction->load('details.product', 'user');

            return response()->json([
                'success' => true,
                'transaction' => $transaction,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

     public function history()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $query = Transaction::with(['user', 'details.product'])
            ->orderBy('transaction_date', 'desc');
        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }
        $transactions = $query->get();
        return view('admin.transactions.history', compact('transactions'));
    }
}