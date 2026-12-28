<?php

namespace App\Http\Middleware;

use App\Services\BookingAuth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(BookingAuth::currentActor() === null){
            if($request->expectsJson()){
                abort(401, 'ログインが必要です');
            }
            return $next($request);
        }
        
        if(! BookingAuth::isAdmin()){
            abort(403, 'この操作は管理者のみ実行できます');
        }
        return $next($request);
    }


}
