<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\User;
use GrahamCampbell\ResultType\Success;
use Illuminate\Container\Attributes\Auth as AttributesAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function index()
    {   
        $books = Books::all();
        return view('user.index',compact('books'));
    }

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('index');
    }

    public function dashboard()
    {
        return view('index');
    }
    public function actionlogin(Request $request)
    {
        $login = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!$login) {
            return redirect()->route('home')
            ->with('error', 'silakan isi form login dengan benar');
        }

        if(Auth::attempt($login)){
            if(Auth::user()->role == 'admin'){ 
                return redirect()->route('dashboard')
                ->with('success','berhasil login sebagai admin');
            }
                return redirect()->route('home')
                ->with('success','berhasil login sebagai user');
        }
        return redirect()->route('login')->with('error', 'gagal login, pastikan email dan password benarwe');
        
    }
        public function actionregister(Request $request)
        {
            $validation = $request->validate([
                'username' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:5'
            ]);

            if (!$validation) {
                return redirect()->back()->with('error', 'silakan isi form register dengan benar');
            }

            User::create([
                'name' => $request->username,
                'email' => $request->email,
                'password' =>$request->password,
                'role' => 'user'
            ]);

            return redirect()->route('auth.login')->with('success', 'berhasil register, silakan login'); 
        }

    }