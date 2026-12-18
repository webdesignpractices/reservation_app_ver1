<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Services\BookingAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function index(){
        return view('admin.login');
    }
    public function login(Request $request){
        $credentials = $request->validate([
            'staff_code' => ['required'],
            'password' => ['required'],    
            ], [
                'staff_code.required' => '社員番号を入力してください',
                'password.required' => 'パスワードを入力してください',
            ]);

            if(Auth::guard('admin')->attempt($credentials)){
                Auth::guard('staff')->logout();

                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            }
            if(Auth::guard('staff')->attempt($credentials)){
                Auth::guard('admin')->logout();

                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            }
            return back()
            ->withErrors(['login_error' => '社員番号かパスワードが違います'])
            ->withInput();
    }


    public function logout(Request $request){

        Auth::guard('admin')->logout();
        Auth::guard('staff')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.dashboard');
    }
}