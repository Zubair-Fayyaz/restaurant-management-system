<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WebsiteController extends Controller
{
    private function cartRows() {
        $cart = session('cart', []);
        if (!is_array($cart) || !$cart) return collect();
        $ids = array_map('intval', array_keys($cart));
        return DB::table('foods')->where('is_available',1)->whereIn('id',$ids)->get()->map(function($f) use($cart) {
            $f->quantity = min(99,max(1,(int)($cart[$f->id] ?? 1)));
            $f->subtotal = (float)$f->price * $f->quantity;
            return $f;
        });
    }
    private function foodRatingQuery($query) {
        $ratings = DB::table('reviews')->select('food_id', DB::raw('AVG(rating) as average_rating'), DB::raw('COUNT(*) as rating_count'))
            ->whereNotNull('food_id')->groupBy('food_id');
        return $query->leftJoinSub($ratings, 'food_ratings', function ($join) {
            $join->on('foods.id', '=', 'food_ratings.food_id');
        })->addSelect(DB::raw('COALESCE(food_ratings.average_rating, 0) as average_rating'), DB::raw('COALESCE(food_ratings.rating_count, 0) as rating_count'));
    }

    public function home() {
        $query = DB::table('foods')->leftJoin('categories','foods.category_id','=','categories.id')
          ->where('foods.is_available',1)->select('foods.*','categories.category_name');
        $foods = $this->foodRatingQuery($query)->orderByDesc('foods.id')->limit(6)->get();
        return view('public.home',compact('foods'));
    }
    public function menu(Request $r) {
        $q=DB::table('foods')->leftJoin('categories','foods.category_id','=','categories.id')->where('foods.is_available',1)
          ->select('foods.*','categories.category_name');
        if($r->filled('category')) $q->where('foods.category_id',(int)$r->query('category'));
        if($r->filled('search')) $q->where('foods.food_name','like','%'.$r->query('search').'%');
        $foods=$this->foodRatingQuery($q)->orderByDesc('foods.id')->get();
        $categories=DB::table('categories')->orderBy('category_name')->get();
        return view('public.menu',compact('foods','categories'));
    }
    public function addToCart(Request $r) {
        $d=$r->validate(['food_id'=>'required|integer|exists:foods,id']);
        $cart=session('cart',[]); $id=(int)$d['food_id']; $cart[$id]=min(99,(int)($cart[$id]??0)+1);
        session(['cart'=>$cart]); return back()->with('success','Item added to cart.');
    }
    public function cart() {
        $items=$this->cartRows(); return view('public.cart',['items'=>$items,'total'=>$items->sum('subtotal')]);
    }
    public function updateCart(Request $r) {
        $cart=[]; foreach((array)$r->input('quantity',[]) as $id=>$qty) {
            $id=(int)$id; $qty=(int)$qty;
            if($id>0 && $qty>0 && DB::table('foods')->where('id',$id)->exists()) $cart[$id]=min(99,$qty);
        }
        session(['cart'=>$cart]); return redirect()->route('cart')->with('success','Cart updated.');
    }
    public function checkout() {
        $items=$this->cartRows(); if($items->isEmpty()) return redirect()->route('cart');
        return view('public.checkout',['items'=>$items,'total'=>$items->sum('subtotal')]);
    }
    public function placeOrder(Request $r) {
        $items=$this->cartRows();
        if($items->isEmpty()) return redirect()->route('cart');
        $d=$r->validate([
          'customer_name'=>'required|string|max:100','phone'=>'required|string|max:30',
          'email'=>'required|email|max:150','order_type'=>'required|in:Dine-In,Takeaway,Delivery',
          'table_number'=>'required_if:order_type,Dine-In|nullable|integer|min:1|max:9999',
          'delivery_address'=>'required_if:order_type,Delivery|nullable|string'
        ]);
        $total=$items->sum('subtotal');
        $orderId=DB::transaction(function() use($d,$items,$total) {
            $id=DB::table('orders')->insertGetId([
              'customer_name'=>$d['customer_name'],'phone'=>$d['phone'],'email'=>$d['email'],
              'delivery_address'=>$d['order_type']==='Delivery'?$d['delivery_address']:($d['order_type']==='Dine-In'?'Dine-In order':'Takeaway order'),
              'total_amount'=>$total,'payment_method'=>'Cash','status'=>'Pending','order_type'=>$d['order_type'],
              'table_number'=>$d['order_type']==='Dine-In'?$d['table_number']:null,'payment_status'=>'Unpaid','created_at'=>now()
            ]);
            foreach($items as $f) DB::table('order_items')->insert([
              'order_id'=>$id,'food_id'=>$f->id,'food_name'=>$f->food_name,'price'=>$f->price,
              'quantity'=>$f->quantity,'subtotal'=>$f->subtotal
            ]);
            return $id;
        });
        session(['cart'=>[],'last_order_id'=>$orderId,'last_order_email'=>$d['email']]);
        return redirect()->route('order.success',['id'=>$orderId]);
    }
    public function orderSuccess($id) {
        abort_unless((int)$id===(int)session('last_order_id'),404);
        $order=DB::table('orders')->where('id',$id)->first(); abort_unless($order,404);
        $email=(string)session('last_order_email','');
        $reviewAllowed=$order->payment_status==='Completed' && in_array($order->order_type,['Dine-In','Takeaway','Delivery'],true) && in_array($order->status,['Completed','Delivered'],true) && $email!=='' && strcasecmp($email,(string)$order->email)===0;
        $existingReview = $reviewAllowed ? DB::table('reviews')->where('order_id',$id)->whereNull('food_id')->first() : null;
        $orderItems = DB::table('order_items')->where('order_id', $id)->orderBy('id')->get();
        if ($reviewAllowed) {
            foreach ($orderItems as $item) {
                $item->review = DB::table('reviews')->where('order_id', $id)->where('food_id', $item->food_id)->first();
            }
        } else {
            foreach ($orderItems as $item) $item->review = null;
        }
        return view('public.order-success',compact('order','reviewAllowed','existingReview','orderItems'));
    }
    /** Return only the current customer's own order status for live tracking. */
    public function orderStatus(int $id) {
        abort_unless((int) session('last_order_id') === $id, 404);
        $order = DB::table('orders')->where('id', $id)->first();
        abort_unless($order, 404);

        $message = match (true) {
            $order->payment_status === 'Completed' => 'Payment confirmed. Thank you for dining with us!',
            $order->payment_status === 'Awaiting Verification' => 'Your payment has been submitted and is awaiting admin verification.',
            $order->status === 'Preparing' => 'Your order is now being prepared.',
            $order->status === 'Completed' && $order->order_type === 'Dine-In' => 'Your dine-in order is ready. Please ask your waiter for assistance.',
            $order->status === 'Completed' && $order->order_type === 'Takeaway' => 'Your takeaway order is ready for collection.',
            $order->status === 'Ready for Pickup' => 'Your takeaway order is ready for collection.',
            $order->status === 'Ready for Dispatch' => 'Your delivery order is ready and waiting for a rider.',
            $order->status === 'Out for Delivery' => 'Your order is on the way.',
            $order->status === 'Delivered' => 'Your order has been delivered. Payment confirmation is pending if applicable.',
            in_array($order->status, ['Pending', 'Sent to Kitchen'], true) => 'Your order has been received and is waiting for the kitchen.',
            default => 'Your order status has been updated.',
        };

        return response()->json([
            'id' => $order->id,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'message' => $message,
            'updated_at' => $order->created_at,
            'review_available' => $order->payment_status==='Completed' && in_array($order->order_type,['Dine-In','Takeaway','Delivery'],true) && in_array($order->status,['Completed','Delivered'],true) && (string)session('last_order_email','')!=='' && strcasecmp((string)session('last_order_email',''),(string)$order->email)===0,
            'review_submitted' => DB::table('order_items')->where('order_id', $id)->whereNotIn('food_id', DB::table('reviews')->select('food_id')->where('order_id', $id)->whereNotNull('food_id'))->doesntExist(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function reservation() { return view('public.reservation'); }
    public function saveReservation(Request $r) {
        $d=$r->validate(['customer_name'=>'required|max:150','email'=>'required|email|max:150','phone'=>'required|max:30','reservation_date'=>'required|date|after_or_equal:today','reservation_time'=>'required','guests'=>'required|integer|min:1|max:30','message'=>'nullable|string']);
        DB::table('reservations')->insert($d+['status'=>'Pending','created_at'=>now()]);
        return back()->with('success','Reservation request sent successfully.');
    }
    public function contact() { return view('public.contact'); }
    public function saveContact(Request $r) {
        $d=$r->validate(['name'=>'required|max:100','email'=>'required|email|max:150','phone'=>'nullable|max:30','message'=>'required|string']);
        DB::table('contact_messages')->insert($d+['created_at'=>now()]);
        return back()->with('success','Your message has been sent successfully!');
    }
    public function review(Request $r) {
        $id=(int)$r->query('id'); $email=(string)(session('last_order_email')??'');
        $order=DB::table('orders')->where('id',$id)->first();
        $allowed=$order && in_array($order->order_type,['Dine-In','Takeaway','Delivery'],true) && in_array($order->status,['Completed','Delivered'],true) && $order->payment_status==='Completed' && $email!=='' && strcasecmp($email,(string)$order->email)===0;
        $items = $allowed ? DB::table('order_items')->where('order_id', $id)->get() : collect();
        if ($allowed) {
            foreach ($items as $item) {
                $item->review = DB::table('reviews')->where('order_id', $id)->where('food_id', $item->food_id)->first();
            }
        }
        return view('public.review',compact('order','allowed','items','id'));
    }
    public function saveReview(Request $r) {
        $d=$r->validate(['order_id'=>'required|integer','food_id'=>'required|integer','rating'=>'required|integer|min:1|max:5','review_text'=>'required|string|max:3000']);
        $email=(string)session('last_order_email',''); $o=DB::table('orders')->where('id',$d['order_id'])->first();
        abort_unless($o && in_array($o->order_type,['Dine-In','Takeaway','Delivery'],true) && in_array($o->status,['Completed','Delivered'],true) && $o->payment_status==='Completed' && $email!=='' && strcasecmp($email,(string)$o->email)===0,403);
        abort_unless(DB::table('order_items')->where('order_id',$o->id)->where('food_id',$d['food_id'])->exists(),403,'This dish was not part of your order.');
        abort_if(DB::table('reviews')->where('order_id',$o->id)->where('food_id',$d['food_id'])->exists(),409,'You have already reviewed this dish.');
        DB::table('reviews')->insert(['order_id'=>$o->id,'food_id'=>$d['food_id'],'customer_name'=>$o->customer_name,'rating'=>$d['rating'],'review_text'=>$d['review_text'],'created_at'=>now()]);
        return redirect()->route('order.success',['id'=>$o->id])->with('success','Thank you for rating this dish.');
    }
}
