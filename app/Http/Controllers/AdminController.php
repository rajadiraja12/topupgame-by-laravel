<?php

namespace App\Http\Controllers;

use Log;
use App\Models\Game;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class AdminController extends Controller
{
    public function dashboard()
    {
        $transaction = DB::table('transactions')->orderByDesc('id')->get();
        return view('admin.dashboard',[
            'transaction' => $transaction,
        ]);
    }

    public function status(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:transactions,id'
        ]);
        $id = $request->id;
        $order = Transaction::findOrFail($id);
        $order->payment_status = 'success';
        $order->save();

        return redirect()->route('dashboard')->with('success','data berhasil diupdate');
    }
    
    public function deletetrans(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:transactions,id'
        ]);
        $id = $request->id;
        DB::table('transactions')->where('id',$request->id)->delete();
        return redirect()->route('dashboard')->with('success', 'data sudah berhasil dihapus');
    }
    public function game()
    {
        $game = DB::table('games')->get();
        return view('admin.game',[
            'games' => $game,
        ]);
    }
    
    public function product()
    {
        $game = DB::table('products')->get();
        $pro = DB::table('games')->get();
        return view('admin.product',[
            'pro' => $game,
            'game' => $pro,
        ]);
    }

    public function deletegame(Request $request)
    {
        $request->validate([
            'id' => 'required|string'
        ]);

        $post = Game::findOrFail($request->id);
        if ($post->tumbnail) {
            $imagePath = public_path('post/'. $post->tumbnail);

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        DB::table('games')->where('id',$request->id)->delete();
        return redirect()->back()->with('success','Data Sudah Terhapus');
    }

    public function deleteproduct(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:products,id'
        ]);

        $product = Product::findOrFail($request->id);
        $product->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }

    public function tambahproduct(Request $request)
    {
        $validGames = DB::table('games')->pluck('game')->toArray();
        $request->validate([
            'tumbnail' => 'required|string',
            'name' => 'required|string',
            'jumlah' => 'required|numeric',
            'price' => 'required|numeric',
            'game' => 'required|string|in:' . implode(',',$validGames)
        ]);

        $name = $request->name;
        $jumlah = $request->jumlah;
        $price = $request->price;
        $game = $request->game;
        $tumbnail = $request->tumbnail;

        Product::create([
            'name' => $name,
            'jumlah' => $jumlah,
            'price' => $price,
            'game' => $game,
            'tumbnail' => $tumbnail,
        ]);

        return redirect()->back()->with('success','Data berhasil ditambahkan !');
    }

    public function tambahgame(Request $request)
    {
        $request->validate([
            'game' => 'required|string',
            'description' => 'required|string',
            'tumbnail' => 'required|file|mimes:jpeg,png,webp,svg|max:2048',
        ]);

        // $games = Game::all();
        // $games->game = $request->input('game');
        // $games->description = $request->description;
        // $games->save(); 

        if ($request->hasFile('tumbnail')) {
            $file = $request->file('tumbnail');
            $name_file = time() . '.png';
            $tujuan_uplod = 'post';
            $file->move($tujuan_uplod,$name_file);
        }else{
            $name_file = 'default_image.jpg';
        }

        $game = $request->game;
        $description = $request->description;

        Game::create([
            'game' => $game,
            'description' => $description,
            'tumbnail' => $name_file,
        ]);

        return redirect()->back();
    }
}
