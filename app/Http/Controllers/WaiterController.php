<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class WaiterController extends Controller
{
 public function dashboard(){
  $orders=DB::table('orders')->whereIn('order_type',['Dine-In','Takeaway'])->where('status','Completed')->whereIn('payment_status',['Pending','Unpaid','Rejected'])->orderBy('id')->get();
  $history=DB::table('payment_verifications')->join('orders','orders.id','=','payment_verifications.order_id')->where('payment_verifications.waiter_id',session('waiter_id'))->select('payment_verifications.*','orders.table_number','orders.customer_name','orders.order_type')->orderByDesc('payment_verifications.id')->limit(30)->get();
  return view('waiter.dashboard',compact('orders','history'));
 }
 public function collect(Request $r,int $order){
  $d=$r->validate(['amount'=>'required|numeric|min:0.01','payment_method'=>'required|in:Cash,Card,Other','notes'=>'nullable|string|max:500']);
  DB::transaction(function()use($order,$d){
   $o=DB::table('orders')->where('id',$order)->lockForUpdate()->first();
   abort_unless($o && in_array($o->order_type,['Dine-In','Takeaway'],true) && $o->status==='Completed' && in_array($o->payment_status,['Pending','Unpaid','Rejected'],true),422,'This order is not available for counter payment collection.');
   abort_if(abs((float)$d['amount']-(float)$o->total_amount)>0.009,422,'Amount must equal the bill total.');
   DB::table('payment_verifications')->where('order_id',$order)->where('status','Pending')->update(['status'=>'Superseded','updated_at'=>now()]);
   DB::table('payment_verifications')->insert(['order_id'=>$order,'waiter_id'=>session('waiter_id'),'rider_id'=>null,'collector_role'=>'waiter','amount'=>$d['amount'],'payment_method'=>$d['payment_method'],'notes'=>$d['notes']??null,'status'=>'Pending','created_at'=>now(),'updated_at'=>now()]);
   DB::table('orders')->where('id',$order)->update(['payment_status'=>'Awaiting Verification','payment_method'=>$d['payment_method']]);
  });
  return back()->with('success','Payment submitted to admin for verification.');
 }
}
