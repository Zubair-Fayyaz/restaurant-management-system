<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Restaurant Manager')</title>
    <style>
        :root{--green:#174b36;--green2:#236447;--ink:#203329;--muted:#68776e;--line:#e3eae5;--bg:#f4f7f4;--orange:#c65b19;--red:#a83232}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.5 Arial,Helvetica,sans-serif}
        .top{background:var(--green);color:#fff;padding:17px 22px}.top-inner{max-width:1180px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:15px}.brand{font-size:22px;font-weight:800;letter-spacing:.4px}.brand small{font-size:12px;font-weight:400;opacity:.8}
        .wrap{max-width:1180px;margin:25px auto;padding:0 18px 35px}nav{display:flex;align-items:center;flex-wrap:wrap;gap:9px;margin:0 0 22px}nav a{color:var(--green);text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:600}nav a:hover{background:#e5eee8}
        .box,.panel{background:#fff;border:1px solid var(--line);border-radius:12px;padding:20px;margin:15px 0;box-shadow:0 3px 14px rgba(25,55,38,.04)}h1,h2,h3{line-height:1.25;margin-top:0}h2{font-size:22px}h3{font-size:18px}
        a{color:var(--green2)}button,.btn{display:inline-block;border:0;border-radius:7px;padding:10px 15px;background:var(--green);color:#fff;font-weight:700;text-decoration:none;cursor:pointer}button:hover,.btn:hover{background:var(--green2)}button.danger,.btn.danger{background:var(--red)}button.secondary{background:#68776e}
        input,select,textarea{width:100%;max-width:100%;padding:10px 11px;border:1px solid #ccd8cf;border-radius:7px;background:#fff;font:inherit;margin:5px 0 12px}label{display:block;font-weight:600;font-size:14px}textarea{min-height:75px;resize:vertical}
        table{width:100%;border-collapse:collapse;background:#fff;min-width:720px}th,td{padding:11px 12px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}th{background:#edf3ee;color:#254936;font-size:13px}tr:last-child td{border-bottom:0}.table-wrap{overflow-x:auto;border:1px solid var(--line);border-radius:10px}
        .msg{padding:12px 15px;border-radius:8px;margin:12px 0;background:#e6f5e9;color:#205b32}.error{padding:12px 15px;border-radius:8px;margin:12px 0;background:#fff0ef;color:#922d2d}.muted{color:var(--muted)}.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px}.stat{background:#f7faf7;border:1px solid var(--line);border-radius:10px;padding:15px}.stat strong{display:block;font-size:26px;color:var(--green)}.inline-form{display:inline}.actions{display:flex;gap:8px;flex-wrap:wrap}.actions form{margin:0}.pill{display:inline-block;padding:4px 9px;border-radius:20px;background:#edf3ee;font-size:12px;font-weight:700}.pill.pending{background:#fff4d8;color:#805700}.pill.approved{background:#e5f5e9;color:#236238}.pill.rejected{background:#fdebea;color:#9b3030}
        @media(max-width:900px){.wrap{padding-left:15px;padding-right:15px}.table-wrap{max-width:100%}}
        @media(max-width:600px){.top{padding:13px 16px}.top-inner{align-items:flex-start;flex-direction:column}.brand{font-size:20px}.wrap{margin:16px auto;padding:0 12px 25px}.box,.panel{padding:15px}nav{gap:3px}nav a{padding:8px 7px;font-size:13px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.stat{padding:12px}.stat strong{font-size:22px}.actions{flex-direction:column;align-items:stretch}.actions button,.actions .btn{width:100%}.inline-form{display:block}.inline-form button{width:100%}.kgrid{grid-template-columns:minmax(0,1fr)!important}.kcard{padding:15px}.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}input,select,textarea,button{font-size:16px}}
    </style>
</head>
<body>
<header class="top"><div class="top-inner"><div class="brand">RESTAURANT MANAGER <small>Restaurant Management</small></div><span>Management Portal</span></div></header>
<main class="wrap">
    <nav>@yield('nav')</nav>
    @if(session('success'))<div class="msg" role="status">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="error" role="alert">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="error" role="alert"><strong>Please correct the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
</body>
</html>
