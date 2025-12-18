<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function app()
    {
        $game = DB::table('games')->get();
        return view('app',[
            'game' => $game
        ]);
    }

    public function showregis()
    {
        return view('regis');
    }

    public function register(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'level' => 'required|in:admin,guru,piket',
            'password' => 'required|string|min:8',
        ];

        $messages = [
            'name.required' => 'Nama harus diisi.',
            'name.string' => 'Nama harus berupa string.',
            'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'email.required' => 'email harus diisi.',
            'email.string' => 'email harus email.',
            'level.required' => 'Level nya harus diisi.',
            'level.in' => 'Level nya harus diisi.',
            'password.required' => 'Kata sandi harus diisi.',
            'password.string' => 'Kata sandi harus berupa string.',
            'password.min' => 'Kata sandi harus memiliki minimal 8 karakter.',
        ];

        $this->validate($request, $rules, $messages);
        
        $name = $request->name;
        $email = $request->email;
        $level = $request->level;
        $pass = Hash::make($request->password);
        User::create([
            'name' => $name,
            'email' => $email,
            'level' => $level,
            'password' => $pass,
        ]);
        // $user = new User();
        // $user->name = 
        // $user->username = 
        // $user->pelajaran = $request->input('pelajaran');
        // $user->level = $request->input('level');
        // $user->password = 
        // $user->save();

        return redirect()->route('lgin')->with('success', 'Registrasi Berhasil, Silahkan Login.');
    }
    
    public function login()
    {
        return view('login');
    }

    public function proses(Request $request)
    {
        $credentials = $request->only(['email','password']);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            switch ($user->level) {
                case 'admin':
                    return redirect()->route('dashboard');
                default:
                    return redirect()->route('lgin');
            }
        }

        return back()->withErrors(['username' => 'Password atau username nya salah, coba ulang !']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('lgin');
    }
}
