<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name'=>'Admin Dao', 'email'=>'admin@dao.com', 'password'=>Hash::make('password'), 'role'=>'admin']);
        User::create(['name'=>'Kasir 1', 'email'=>'kasir@dao.com', 'password'=>Hash::make('password'), 'role'=>'kasir']);

        $cats = ['Makanan', 'Minuman', 'Rumah Tangga', 'ATK', 'Perawatan'];
        foreach ($cats as $c) Category::create(['category_name'=>$c]);

        $prods = [
            ['category_id'=>1, 'product_name'=>'Indomie Goreng', 'barcode'=>'8991234567001', 'buy_price'=>2500, 'sell_price'=>3500, 'stock'=>100],
            ['category_id'=>1, 'product_name'=>'Chitato 68g', 'barcode'=>'8991234567002', 'buy_price'=>8000, 'sell_price'=>12000, 'stock'=>50],
            ['category_id'=>2, 'product_name'=>'Aqua 600ml', 'barcode'=>'8991234567003', 'buy_price'=>2500, 'sell_price'=>4000, 'stock'=>200],
            ['category_id'=>2, 'product_name'=>'Teh Botol', 'barcode'=>'8991234567004', 'buy_price'=>4000, 'sell_price'=>6000, 'stock'=>100],
            ['category_id'=>3, 'product_name'=>'Sabun Cuci Piring', 'barcode'=>'8991234567005', 'buy_price'=>8000, 'sell_price'=>12000, 'stock'=>30],
            ['category_id'=>4, 'product_name'=>'Buku Tulis', 'barcode'=>'8991234567006', 'buy_price'=>3000, 'sell_price'=>5000, 'stock'=>80],
            ['category_id'=>5, 'product_name'=>'Sabun Mandi', 'barcode'=>'8991234567007', 'buy_price'=>5000, 'sell_price'=>8000, 'stock'=>60],
        ];
        foreach ($prods as $p) Product::create($p);
    }
}