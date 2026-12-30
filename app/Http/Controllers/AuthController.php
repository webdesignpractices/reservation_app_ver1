<?php

namespace App\Http\Controllers;
use Tests\TestCase;
use App\Support\Flash;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Service;
use App\Models\Staff;


class AuthController extends Controller
{
    public function index(){
        return view('user.login');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],    
            ]);

            if(Auth::attempt($credentials)){
                $request->session()->regenerate();
                return Flash::success(redirect()->intended(route('user.mypage')) , 'ログインしました');
            }
            
            return back()
            ->withErrors(['login_error' => 'メールアドレスかパスワードが違います'])
            ->withInput();
    }

    public function headerName(){
       $user = Auth::user();

       return view('components.layout',['user' => $user]);
    }


    public function logout(Request $request){

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Flash::success(redirect()->route('home') , 'ログアウトしました');
    }

    public function mypage(){
        $user = Auth::user();
        
        $appointments = $user->appointments()->where('status','confirmed')->get();
        return view('user.mypage',['appointments' => $appointments]);
    }

    public function cancelledReservation(){
        $user = Auth::user();
        $appointments = $user->appointments()->where('status', 'cancelled')->get();

        return view('user.user_cancelled',['appointments' => $appointments]);
    }

    public function backHome(Request $request){
            return view('home.home');
        }
    


}
