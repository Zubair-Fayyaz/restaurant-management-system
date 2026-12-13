<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $a = DB::table('admin')->where('email', $d['email'])->first();
        if (!$a || !Hash::check($d['password'], $a->password)) return back()->with('error', 'Invalid admin login.');
        $r->session()->regenerate();
        $r->session()->put(['admin_id' => $a->id, 'admin_name' => $a->username]);
        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $r)
    {
        $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function waiterLogin(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $w = DB::table('waiters')->where('email', $d['email'])->where('active', 1)->first();
        if (!$w || !Hash::check($d['password'], $w->password)) return back()->with('error', 'Invalid waiter login.');
        $r->session()->regenerate();
        $r->session()->put(['waiter_id' => $w->id, 'waiter_name' => $w->name]);
        return redirect()->route('waiter.dashboard');
    }

    public function waiterLogout(Request $r)
    {
        $r->session()->forget(['waiter_id', 'waiter_name']); $r->session()->regenerate();
        return redirect()->route('waiter.login');
    }

    public function kitchenLogin(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $k = DB::table('kitchen_users')->where('email', $d['email'])->where('active', 1)->first();
        if (!$k || !Hash::check($d['password'], $k->password)) return back()->with('error', 'Invalid kitchen login.');
        $r->session()->regenerate();
        $r->session()->put(['kitchen_id' => $k->id, 'kitchen_name' => $k->name]);
        return redirect()->route('kitchen.dashboard');
    }

    public function riderLogin(Request $r)
    {
        $d=$r->validate(['email'=>'required|email','password'=>'required']);
        $u=DB::table('riders')->where('email',$d['email'])->where('active',1)->first();
        if(!$u || !Hash::check($d['password'],$u->password)) return back()->with('error','Invalid rider login.');
        $r->session()->regenerate(); $r->session()->put(['rider_id'=>$u->id,'rider_name'=>$u->name]);
        return redirect()->route('rider.dashboard');
    }

    public function googleLogin()
    {
        abort_if(!config('services.google.client_id'), 503, 'Set GOOGLE_CLIENT_ID in .env first.');
        $nonce = bin2hex(random_bytes(32));
        session(['google_login_nonce' => $nonce]);
        return view('auth.google-login', ['nonce'=>$nonce, 'clientId'=>config('services.google.client_id')]);
    }

    public function googleCallback(Request $request)
    {
        $request->validate(['credential'=>'required|string','csrf_token'=>'required|string']);
        $nonce=(string)session('google_login_nonce','');
        abort_unless($nonce !== '' && hash_equals($nonce,(string)$request->input('csrf_token')),419);
        $response=\Illuminate\Support\Facades\Http::timeout(12)->get('https://oauth2.googleapis.com/tokeninfo',['id_token'=>$request->input('credential')]);
        abort_unless($response->successful(),401,'Google could not verify sign-in.');
        $c=$response->json(); $client=(string)config('services.google.client_id');
        abort_unless(($c['aud']??'')===$client && in_array(($c['iss']??''),['accounts.google.com','https://accounts.google.com'],true) && (int)($c['exp']??0)>time() && in_array($c['email_verified']??false,[true,'true','1',1],true) && hash_equals($nonce,(string)($c['nonce']??'')),401,'Google verification failed.');
        $email=strtolower(trim((string)($c['email']??''))); $name=trim((string)($c['name']??''));
        abort_unless(filter_var($email,FILTER_VALIDATE_EMAIL) && $name!=='',422);
      
       $u = DB::table('users')->where('email', $email)->first();

if ($u) {
    $updates = ['name' => $name];

    if (Schema::hasColumn('users', 'updated_at')) {
        $updates['updated_at'] = now();
    }

    DB::table('users')->where('id', $u->id)->update($updates);

    $id = $u->id;
} else {
    $userData = [
        'name' => $name,
        'email' => $email,
        'password' => Hash::make(bin2hex(random_bytes(32))),
    ];

    if (Schema::hasColumn('users', 'created_at')) {
        $userData['created_at'] = now();
    }

    if (Schema::hasColumn('users', 'updated_at')) {
        $userData['updated_at'] = now();
    }

    $id = DB::table('users')->insertGetId($userData);
}
        $request->session()->regenerate(); $request->session()->forget('google_login_nonce');
        $request->session()->put(['customer_id'=>$id,'customer_name'=>$name,'customer_email'=>$email]);
        return redirect()->route('home');
    }

    public function customerLogout(Request $request)
    {
        $request->session()->forget(['customer_id','customer_name','customer_email','last_order_id','last_order_email']); $request->session()->regenerate();
        return redirect()->route('home');
    }

}
