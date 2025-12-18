<?php

namespace App\Http\Controllers;

use Midtrans\Snap;
use Midtrans\Config;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

class PaymentController extends Controller
{
    public function index(Request $request, $game)
    {
        $products = DB::table('products')->where('game',$game)->get();
        return view('data', compact('products'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|string',
            'server_id' => 'required|string',
            'whatsapp' => 'required|string',
        ]);

        $product = Product::find($request->product_id);

        $transaction = new Transaction();
        $transaction->product_id = $product->id;
        $transaction->order_id = 'ORD-' . time(); // Generate unique order ID
        $transaction->amount = $product->price;
        $transaction->payment_status = 'pending'; // Set initial status
        $transaction->user_id = $request->user_id; // Simpan user_id
        $transaction->server_id = $request->server_id; // Simpan server_id
        $transaction->whatsapp = $request->whatsapp; // Simpan whatsapp
        $transaction->save();
        
        // Konfigurasi Midtrans
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Buat transaksi
        $params = [
            'transaction_details' => [
                'order_id' => $transaction->order_id,
                'gross_amount' => $transaction->amount,
            ],
            'customer_details' => [
                'first_name' => 'Customer',
                'email' => 'customer@example.com',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        Cookie::queue(Cookie::make('transaction_id', $transaction->id, 525600, '/', null, false, true));

        return response()->json(['snapToken' => $snapToken]);
    }
}
