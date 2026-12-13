<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class AdminController extends Controller
{
 public function dashboard(){
  $stats=['orders'=>DB::table('orders')->count(),'today'=>DB::table('orders')->whereDate('created_at',today())->count(),'pending_payments'=>DB::table('payment_verifications')->where('status','Pending')->count(),'unassigned'=>DB::table('orders')->where('order_type','Delivery')->whereIn('status',['Pending','Sent to Kitchen','Preparing','Ready for Dispatch','Out for Delivery'])->whereIn('payment_status',['Pending','Unpaid','Rejected'])->whereNull('rider_id')->count(),'reservations'=>DB::table('reservations')->where('status','Pending')->count(),'messages'=>DB::table('contact_messages')->count(),'paid_revenue'=>DB::table('orders')->where('payment_status','Completed')->sum('total_amount'),'completed_orders'=>DB::table('orders')->whereIn('status',['Completed','Delivered'])->count(),'menu_items'=>DB::table('foods')->count(),'active_riders'=>DB::table('riders')->where('active',1)->count()];
  $recent=DB::table('orders')->orderByDesc('id')->limit(10)->get(); return view('admin.dashboard',compact('stats','recent'));
 }
 public function payments(){
  $payments=DB::table('payment_verifications')->join('orders','orders.id','=','payment_verifications.order_id')->leftJoin('waiters','waiters.id','=','payment_verifications.waiter_id')->leftJoin('riders','riders.id','=','payment_verifications.rider_id')->select('payment_verifications.*','orders.customer_name','orders.phone','orders.order_type','orders.payment_status as order_payment_status','orders.table_number','orders.delivery_address','orders.total_amount','orders.status as order_status','waiters.name as waiter_name','riders.name as rider_name')->orderByDesc('payment_verifications.id')->get();
  return view('admin.payments',compact('payments'));
 }
 public function verifyPayment(Request $r,$id){
  $d=$r->validate(['decision'=>'required|in:approve,reject','admin_note'=>'nullable|string|max:500']);
  DB::transaction(function()use($id,$d){
   $p=DB::table('payment_verifications')->where('id',$id)->lockForUpdate()->first(); abort_unless($p && $p->status==='Pending',404);
   $o=DB::table('orders')->where('id',$p->order_id)->lockForUpdate()->first(); abort_unless($o,404);
   $ready=($o->order_type==='Delivery' && $o->status==='Delivered') || (in_array($o->order_type,['Dine-In','Takeaway'],true) && $o->status==='Completed');
   abort_unless($ready,422,'Order must be completed/delivered before payment approval.');
   $new=$d['decision']==='approve'?'Approved':'Rejected';
   DB::table('payment_verifications')->where('id',$id)->update(['status'=>$new,'verified_by'=>session('admin_id'),'verified_at'=>now(),'notes'=>trim(($p->notes??'')."\nAdmin: ".($d['admin_note']??'')),'updated_at'=>now()]);
   DB::table('orders')->where('id',$p->order_id)->update(['payment_status'=>$new==='Approved'?'Completed':'Rejected','payment_completed_at'=>$new==='Approved'?now():null]);
  }); return back()->with('success',$d['decision']==='approve'?'Payment approved.':'Payment rejected.');
 }
 public function waiters(){return view('admin.waiters',['waiters'=>DB::table('waiters')->orderBy('name')->get()]);}
 public function createWaiter(Request $r){$d=$r->validate(['name'=>'required|max:100','email'=>'required|email|unique:waiters,email','password'=>'required|min:8']);DB::table('waiters')->insert(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password']),'active'=>1,'created_at'=>now(),'updated_at'=>now()]);return back()->with('success','Waiter created.');}
 public function kitchenUsers(){return view('admin.kitchen-users',['kitchenUsers'=>DB::table('kitchen_users')->orderBy('name')->get()]);}
 public function createKitchenUser(Request $r){$d=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:255|unique:kitchen_users,email','password'=>'required|string|min:8']);DB::table('kitchen_users')->insert(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password']),'active'=>1,'created_at'=>now(),'updated_at'=>now()]);return back()->with('success','Kitchen staff account created.');}
 public function toggleKitchenUser($id){$u=DB::table('kitchen_users')->find($id);abort_unless($u,404);DB::table('kitchen_users')->where('id',$id)->update(['active'=>!$u->active]);return back()->with('success','Kitchen account updated.');}
 public function riders(){return view('admin.riders',['riders'=>DB::table('riders')->orderBy('name')->get()]);}
 public function createRider(Request $r){$d=$r->validate(['name'=>'required|max:100','email'=>'required|email|unique:riders,email','password'=>'required|min:8']);DB::table('riders')->insert(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password']),'active'=>1,'created_at'=>now(),'updated_at'=>now()]);return back()->with('success','Rider account created.');}
 public function toggleRider($id){$u=DB::table('riders')->find($id);abort_unless($u,404);DB::table('riders')->where('id',$id)->update(['active'=>!$u->active]);return back()->with('success','Rider account updated.');}
 public function orders(){ $orders=DB::table('orders')->leftJoin('riders','riders.id','=','orders.rider_id')->select('orders.*','riders.name as rider_name')->orderByDesc('orders.id')->paginate(30);$riders=DB::table('riders')->where('active',1)->orderBy('name')->get();return view('admin.orders',compact('orders','riders')); }
 public function assignRider(Request $r,$id){$d=$r->validate(['rider_id'=>'required|integer|exists:riders,id']);$o=DB::table('orders')->where('id',$id)->first();$rider=DB::table('riders')->where('id',$d['rider_id'])->where('active',1)->exists();abort_unless($rider,422,'Select an active rider.');abort_unless($o && $o->order_type==='Delivery' && in_array($o->status,['Pending','Sent to Kitchen','Preparing','Ready for Dispatch','Out for Delivery'],true) && in_array($o->payment_status,['Unpaid','Pending','Rejected'],true),422,'Only active, unpaid delivery orders can be assigned.');DB::table('orders')->where('id',$id)->update(['rider_id'=>$d['rider_id'],'assigned_at'=>now()]);return back()->with('success','Rider assigned. The order will appear on their dashboard now; delivery actions unlock when the kitchen is ready.');}
 public function reservations(){return view('admin.reservations',['reservations'=>DB::table('reservations')->orderByDesc('id')->paginate(30)]);}
 public function updateReservation(Request $r,$id){$d=$r->validate(['status'=>'required|in:Pending,Confirmed,Cancelled,Completed']);DB::table('reservations')->where('id',$id)->update(['status'=>$d['status']]);return back()->with('success','Reservation updated.');}
 public function messages(){return view('admin.messages',['messages'=>DB::table('contact_messages')->orderByDesc('id')->paginate(30)]);}
 public function reviews(){ $reviews=DB::table('reviews')->leftJoin('foods','foods.id','=','reviews.food_id')->select('reviews.*','foods.food_name')->orderByDesc('reviews.id')->paginate(30); return view('admin.reviews',compact('reviews')); }
 public function foods(){ $foods=DB::table('foods')->leftJoin('categories','categories.id','=','foods.category_id')->select('foods.*','categories.category_name')->orderByDesc('foods.id')->get();$categories=DB::table('categories')->orderBy('category_name')->get();return view('admin.foods',compact('foods','categories')); }
 public function createFood(Request $r){$d=$r->validate(['food_name'=>'required|max:150','category_id'=>'nullable|integer|exists:categories,id','description'=>'nullable|string','price'=>'required|numeric|min:0.01']);DB::table('foods')->insert($d+['image'=>'']);return back()->with('success','Menu item created.');}
 public function toggleFood($id){$f=DB::table('foods')->find($id);abort_unless($f,404);DB::table('foods')->where('id',$id)->update(['is_available'=>!$f->is_available]);return back()->with('success','Menu item availability updated.');}

}
