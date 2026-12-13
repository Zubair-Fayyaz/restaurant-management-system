<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Symfony\Component\HttpFoundation\Response;
class AdminOnly {
 public function handle(Request $request, Closure $next): Response {
  return session()->has('admin_id') ? $next($request) : redirect()->route('login');
 }
}
