<?php

namespace App\Http\Middleware;

use App\Traits\ResponseTrait;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OTP
{
    use ResponseTrait;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(!Auth::check()){
            return response([
                'success' => false,
                "authorized"=> false,
                'message' => "Authentication Fail",
            ], 401);
        }

        if(Auth::user()->phone_verified_at == null || Auth::user()->phone_verified_at==""){
            return response([
                'success' => false,
                "authorized"=> false,
                'message' => "Authentication Fail",
            ], 401);
        }

        return $next($request);
    }
}
