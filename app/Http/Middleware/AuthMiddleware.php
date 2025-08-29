<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('id_client')) {
            return redirect('/login')->with('message', 'Veuillez vous connecter pour accéder à cette page.');
        }
        return $next($request);
    }
}
