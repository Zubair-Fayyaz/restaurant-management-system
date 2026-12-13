<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
class KitchenOnly {
 public function handle(Request $request, Closure $next): Response {
  $id=$request->session()->get('kitchen_id');
  if(!$id) return redirect()->route('kitchen.login');
  if(!DB::table('kitchen_users')->where('id',$id)->where('active',1)->exists()){
   $request->session()->forget(['kitchen_id','kitchen_name']);$request->session()->regenerate();
   return redirect()->route('kitchen.login')->with('error','This kitchen account is inactive.');
  }
  return $next($request);
 }
}
