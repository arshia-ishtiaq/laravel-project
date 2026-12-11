<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Stoneacre Live Chat')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background: #f3f4f6; color: #1c1f1d; min-height: 100vh; }
        nav { background: #1b7a33; color: #fff; padding: .875rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        nav .brand { font-weight: 700; font-size: 1rem; }
        nav .right { display: flex; align-items: center; gap: 1rem; font-size: .875rem; }
        nav .user-info { opacity: .85; }
        nav form button { background: transparent; border: 1px solid rgba(255,255,255,.5); color: #fff; padding: .3rem .7rem; border-radius: 6px; cursor: pointer; font-size: .8rem; }
        nav form button:hover { background: rgba(255,255,255,.12); }
        .container { max-width: 1000px; margin: 1.5rem auto; padding: 0 1rem; }
        h1 { font-size: 1.2rem; font-weight: 700; margin-bottom: 1.25rem; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.08); overflow: hidden; margin-bottom: 1.5rem; }
        .card-header { padding: .75rem 1.25rem; border-bottom: 1px solid #e5e7eb; font-weight: 700; font-size: .9rem; display: flex; align-items: center; justify-content: space-between; }
        .badge { display: inline-block; padding: .15rem .55rem; border-radius: 999px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .02em; }
        .badge-role { background: rgba(255,255,255,.25); color: #fff; }
        .badge-waiting { background: #fef3c7; color: #92400e; }
        .badge-active  { background: #d1fae5; color: #065f46; }
        .badge-closed  { background: #e5e7eb; color: #4b5563; }
        .badge-desk    { background: #ede9fe; color: #5b21b6; }
        .count { display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 50%; background: #1b7a33; color: #fff; font-size: .72rem; font-weight: 700; margin-left: .4rem; }
        table { width: 100%; border-collapse: collapse; }
        table th { padding: .625rem 1.25rem; text-align: left; font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: #6b7280; border-bottom: 1px solid #e5e7eb; }
        table td { padding: .8rem 1.25rem; border-bottom: 1px solid #f3f4f6; font-size: .875rem; vertical-align: middle; }
        table tr:last-child td { border-bottom: 0; }
        .btn { display: inline-block; padding: .35rem .8rem; border-radius: 6px; font-size: .8rem; font-weight: 600; cursor: pointer; border: 0; text-decoration: none; white-space: nowrap; }
        .btn-primary { background: #1b7a33; color: #fff; }
        .btn-primary:hover { background: #165c27; }
        .btn-secondary { background: #e5e7eb; color: #374151; }
        .btn-secondary:hover { background: #d1d5db; }
        .btn-danger { background: #fee2e2; color: #991b1b; }
        .btn-danger:hover { background: #fecaca; }
        .btn-sm { padding: .25rem .6rem; font-size: .75rem; }
        .empty { padding: 2rem; text-align: center; color: #9ca3af; font-size: .875rem; }
        .alert { padding: .7rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-size: .875rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .text-muted { color: #6b7280; font-size: .8rem; }
        select, input[type=text] { padding: .4rem .6rem; border: 1px solid #d1d5db; border-radius: 6px; font-size: .875rem; }
        select:focus, input[type=text]:focus { outline: none; border-color: #1b7a33; box-shadow: 0 0 0 2px rgba(27,122,51,.15); }
    </style>
    @stack('head')
</head>
<body>
    <nav>
        <span class="brand">Stoneacre Live Chat</span>
        <div class="right">
            <span class="user-info">
                {{ auth()->user()->name }}
                <span class="badge badge-role">{{ auth()->user()->role }}</span>
            </span>
            @if(auth()->user()->role === 'supervisor')
                <a href="{{ route('supervisor.desks') }}" class="btn btn-secondary btn-sm" style="border:1px solid rgba(255,255,255,.4);background:transparent;color:#fff;">Manage Desks</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Sign out</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
