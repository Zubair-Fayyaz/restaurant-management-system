<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class CustomerOnly {
    public function handle(Request $request, Closure $next): Response {
        return $request->session()->has('customer_id') ? $next($request) : redirect()->route('google.login');
    }
}
