<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']])) {
            return redirect()->route('admin.admin')->with('success', 'Selamat datang!');
        }

        return redirect()->route('auth.login')->withErrors(['email' => 'Email atau password salah.']);
    }

    public function loginForm()
    {
        return view('auth.login');
    }

    public function admin()
    {
        $totalBerita = \App\Models\News::count();
        $totalKegiatan = \App\Models\Activity::count();
        $totalReply = \App\Models\Contact::count();

        return view('admin.admin', compact('totalBerita', 'totalKegiatan', 'totalReply'));
    }


    public function index()
    {
        $activities = Activity::orderBy('created_at','desc')->take(5)->get();
        $news = News::orderBy('created_at','desc')->take(5)->get();

        return view('welcome', compact('activities', 'news'));
    }



    /**
     * Remove the specified resource from storage.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('auth.login')->with('success', 'Anda telah logout.');
    }
}
