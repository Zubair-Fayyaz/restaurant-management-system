<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class WaiterOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $waiterId = $request->session()->get('waiter_id');

        if (!$waiterId) {
            return redirect()->route('waiter.login');
        }

        // A disabled waiter loses access immediately, even if already logged in.
        $active = DB::table('waiters')->where('id', $waiterId)->where('active', 1)->exists();
        if (!$active) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('waiter.login')->with('error', 'This waiter account is inactive.');
        }

        return $next($request);
    }
}
