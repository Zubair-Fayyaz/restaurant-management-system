<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class RiderController extends Controller
{
 public function dashboard(){
  $orders=DB::table('orders')->where('rider_id',session('rider_id'))->where('order_type','Delivery')->whereNotIn('status',['Cancelled','Canceled'])->orderByRaw("CASE status WHEN 'Ready for Dispatch' THEN 1 WHEN 'Out for Delivery' THEN 2 WHEN 'Delivered' THEN 3 ELSE 0 END")->orderBy('id')->get();
  $history=DB::table('payment_verifications')->join('orders','orders.id','=','payment_verifications.order_id')->where('payment_verifications.rider_id',session('rider_id'))->select('payment_verifications.*','orders.customer_name','orders.delivery_address')->orderByDesc('payment_verifications.id')->limit(30)->get();
  return view('rider.dashboard',compact('orders','history'));
 }
 public function updateStatus(Request $r,int $order){
  $d=$r->validate(['new_status'=>'required|in:Out for Delivery,Delivered']);
  DB::transaction(function()use($order,$d){
   $o=DB::table('orders')->where('id',$order)->lockForUpdate()->first();
   abort_unless($o && (int)$o->rider_id===(int)session('rider_id'),404);
   if($d['new_status']==='Out for Delivery'){
    abort_unless($o->status==='Ready for Dispatch',422,'Order is not ready for dispatch.');
    DB::table('orders')->where('id',$order)->update(['status'=>'Out for Delivery','picked_up_at'=>now()]);
   }else{
    abort_unless($o->status==='Out for Delivery',422,'Mark the order out for delivery first.');
    DB::table('orders')->where('id',$order)->update(['status'=>'Delivered','delivered_at'=>now()]);
   }
  });
  return back()->with('success','Delivery status updated.');
 }
 public function collect(Request $r,int $order){
  $d=$r->validate(['amount'=>'required|numeric|min:0.01','payment_method'=>'required|in:Cash,Card,Other','notes'=>'nullable|string|max:500']);
  DB::transaction(function()use($order,$d){
   $o=DB::table('orders')->where('id',$order)->lockForUpdate()->first();
   abort_unless($o && (int)$o->rider_id===(int)session('rider_id') && $o->order_type==='Delivery' && $o->status==='Delivered' && in_array($o->payment_status,['Pending','Unpaid','Rejected'],true),422,'This delivery is not available for payment collection.');
   abort_if(abs((float)$d['amount']-(float)$o->total_amount)>0.009,422,'Amount must equal the bill total.');
   DB::table('payment_verifications')->where('order_id',$order)->where('status','Pending')->update(['status'=>'Superseded','updated_at'=>now()]);
   DB::table('payment_verifications')->insert(['order_id'=>$order,'waiter_id'=>null,'rider_id'=>session('rider_id'),'collector_role'=>'rider','amount'=>$d['amount'],'payment_method'=>$d['payment_method'],'notes'=>$d['notes']??null,'status'=>'Pending','created_at'=>now(),'updated_at'=>now()]);
   DB::table('orders')->where('id',$order)->update(['payment_status'=>'Awaiting Verification','payment_method'=>$d['payment_method']]);
  });
  return back()->with('success','Delivery payment submitted for admin verification.');
 }
 public function logout(Request $r){$r->session()->forget(['rider_id','rider_name']);$r->session()->regenerate();return redirect()->route('rider.login');}
}
