<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة الإدارة') · نبض</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/clinic.css'])
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">ن</span>
            <span><strong>نبض</strong><small>إدارة الرعاية الصحية</small></span>
        </a>
        <div class="side-label">القائمة الرئيسية</div>
        <nav class="side-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><span>◫</span> نظرة عامة</a>
            <a href="{{ route('departments.index') }}" class="{{ request()->routeIs('departments.*') ? 'active' : '' }}"><span>▦</span> الأقسام الطبية</a>
            <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'active' : '' }}"><span>♧</span> سجلات المرضى</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="secure-note"><span class="secure-dot"></span><div><b>بياناتك بأمان</b><small>مساحة عمل محمية</small></div></div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="logout-button" type="submit">↪ تسجيل الخروج</button>
            </form>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <div><span class="eyebrow">مساحة العمل الطبية</span><h1>@yield('heading', 'مرحباً بك')</h1></div>
            <div class="user-chip"><span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span><b>{{ auth()->user()->name }}</b><small>مدير النظام</small></span></div>
        </header>
        <section class="page-content">
            @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="alert danger">{{ session('error') }}</div> @endif
            @if($errors->any())
                <div class="alert danger"><b>يرجى مراجعة البيانات التالية:</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
            <footer class="footer">نبض <span>·</span> نظام إدارة الرعاية الصحية <span>·</span> {{ date('Y') }}</footer>
        </section>
    </main>
</div>
</body>
</html>
