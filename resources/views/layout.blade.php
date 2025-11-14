<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    {{-- ✅ نوبار سراسری --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-info p-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('notes.index') }}">📝 یادداشت‌ نگار</a>
            <div class="d-flex">
                <a href="{{ route('notes.index') }}" class="nav-link text-light">خانه</a>
                <a href="{{ route('notes.create') }}" class="nav-link text-light">ایجاد یادداشت</a>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link text-light">خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link text-light">ورود</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html> 