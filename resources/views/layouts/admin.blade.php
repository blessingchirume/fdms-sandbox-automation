<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<header class="topbar">
    <div class="container">
        <div class="brand">ZIMRA Admin</div>
        <nav class="nav">
            <a href="{{ route('admin.tenants.index') }}" class="nav-link {{ request()->is('admin/tenants*') ? 'active' : '' }}">Tenants</a>
        </nav>
    </div>
    @if(session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
</header>

<main class="container">
    @hasSection('page-header')
        <div class="page-header">
            <div>
                <h1>@yield('page-header')</h1>
                @yield('page-subtitle')
            </div>
            <div class="page-actions">
                @yield('page-actions')
            </div>
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>

