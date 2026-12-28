<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مطبعة الورق')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <header class="bg-white border-bottom">
        <div class="container py-3" style="max-width: 800px;">
            <div class="fs-4 mb-2">مطبعة الورق</div>
            <nav class="nav nav-pills gap-1" aria-label="التنقل">
                <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a>
                <a @class(['nav-link', 'active' => request()->routeIs('products.*')]) href="{{ route('products.index') }}">المطبوعات</a>
                <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">من نحن</a>
                <a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">تواصل معنا</a>
                <a @class(['nav-link', 'active' => request()->routeIs('hours')]) href="{{ route('hours') }}">أوقات العمل</a>
            </nav>
        </div>
    </header>

    <main class="container py-4" style="max-width: 800px;">
        @yield('content')
    </main>

    <footer class="container text-secondary border-top py-3" style="max-width: 800px;">
        مطبعة الورق · {{ date('Y') }}
    </footer>
</body>
</html>
