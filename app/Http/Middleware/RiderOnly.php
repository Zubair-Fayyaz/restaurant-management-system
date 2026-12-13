<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
class RiderOnly {
    public function handle(Request $request, Closure $next): Response {
        $id=$request->session()->get('rider_id');
        if (!$id) return redirect()->route('rider.login');
        if (!DB::table('riders')->where('id',$id)->where('active',1)->exists()) {
            $request->session()->forget(['rider_id','rider_name']);
            $request->session()->regenerate();
            return redirect()->route('rider.login')->with('error','This rider account is inactive.');
        }
        return $next($request);
    }
}
