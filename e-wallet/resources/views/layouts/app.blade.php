<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MyWallet')</title>
<style>
nav[role="navigation"] svg{width:16px!important;height:16px!important;max-width:16px!important;max-height:16px!important}nav[role="navigation"]{display:flex;align-items:center;flex-wrap:wrap;gap:6px;font-size:14px}nav[role="navigation"] a,nav[role="navigation"] span{line-height:1.4}nav[role="navigation"] a{text-decoration:none}nav[role="navigation"] svg path{stroke-width:2}:root{--blue:#2563eb;--dark:#172554;--muted:#64748b;--bg:#f4f7fb;--line:#e5eaf2}*{box-sizing:border-box}body{margin:0;background:var(--bg);font:15px Arial,sans-serif;color:#172033}header{background:var(--blue);border-bottom:1px solid var(--line);padding:15px 5%;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}.brand{font-size:21px;font-weight:800;color:white;text-decoration:none}.nav{display:flex;gap:15px;align-items:center;flex-wrap:wrap}.nav a{color:#fff;text-decoration:none}.nav a:hover{background:rgba(255,255,255,.15)}main{max-width:1050px;margin:20px auto;padding:0 18px}.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:17px;margin-bottom:18px;box-shadow:0 4px 16px #0f172a08}h1{font-size:26px;margin:0 0 8px}h2{font-size:19px;margin:0 0 16px}.muted{color:var(--muted)}.balance{font-size:28px;font-weight:800;margin:12px 0}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px}label{display:block;font-weight:600;margin:14px 0 6px}input,textarea,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:9px;font-size:15px;background:white}button,.btn{display:inline-block;border:0;border-radius:9px;background:var(--blue);color:#fff;padding:11px 16px;text-decoration:none;font-weight:700;cursor:pointer}.btn.secondary{background:#eaf1ff;color:var(--blue)}.btn.dark{background:#172554}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.alert{padding:12px 15px;border-radius:9px;margin-bottom:15px;background:#dcfce7;color:#166534}.errors{background:#fee2e2;color:#991b1b;padding:12px 28px;border-radius:9px}table{width:100%;border-collapse:collapse;font-size:13px}th,td{text-align:left;padding:9px;border-bottom:1px solid var(--line)}th{color:var(--muted);font-size:13px}.right{text-align:right}.auth{max-width:460px;margin:55px auto}.small{font-size:13px}footer{text-align:center;color:var(--muted);padding:25px}.a{color:white;text-decoration:none}@media(max-width:600px){header{padding:14px 18px}.nav{gap:10px}.nav a{font-size:14px}}
</style>
@stack('head')
</head>
<body>
<header>
    <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">PEW</a>
    @auth
    <nav class="nav">
        <a href="{{ route('dashboard') }}">Dashboard</a><a href="{{ route('transactions') }}">Transactions</a><a href="{{ route('profile') }}">Profile</a>
        @if(auth()->user()->role === 'admin')<a href="{{ route('admin') }}">Admin</a>@endif
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn dark" type="submit">Logout</button></form>
    </nav>
    @endauth
</header>
<main>
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @if($errors->any())<ul class="errors">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
    @yield('content')
</main>
<footer>Personal E-Wallet · Simple project built with Laravel</footer>
@stack('scripts')
</body></html>
