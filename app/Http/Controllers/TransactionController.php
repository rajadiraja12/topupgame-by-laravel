<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function transaksi(Request $request)
    {
        // $transaction=DB::table('transactions')->orderByDesc('id')->get();
        $transactionId = $request->cookie('transaction_id');
        if (!$transactionId) {
            return redirect()->route('app');
        }

        // Ambil transaksi berdasarkan ID
        $data = Transaction::find($transactionId);

        if (!$data) {
            return redirect()->route('app');
        }

        // dd($transaction);
        return view('transaksi',compact('data'));
    }
}
