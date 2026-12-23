<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
    public function register(Request $r) {
        $data = $r->validate(['name'=>'required|max:100','email'=>'required|email|unique:users',
            'whatsapp'=>['required','regex:/^(0|62)8[0-9]{7,12}$/'],'password'=>'required|min:8|confirmed']);
        Auth::login(User::create($data));
        $r->session()->regenerate();
        return redirect()->route('home');
    }
    public function login(Request $r) {
        $c = $r->validate(['email'=>'required|email','password'=>'required']);
        if (!Auth::attempt($c)) return back()->withErrors(['email'=>'Email atau password salah.'])->onlyInput('email');
        $r->session()->regenerate();
        return redirect()->intended('/');
    }
    public function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect('/');
    }
}
