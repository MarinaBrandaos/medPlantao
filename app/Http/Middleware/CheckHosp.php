<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserType;


class CheckHosp
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Se não estiver logado ou não for contratante
        if (!$user || $user->user_type !== UserType::Contratantes) {
            return redirect()->route('login')->withErrors('Acesso negado.');
        }
        return $next($request);
    }
}
