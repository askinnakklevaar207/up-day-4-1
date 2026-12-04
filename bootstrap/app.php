<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Учусь.РФ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #ced4da; color: #212529; }
        .bg-primary-brand { background-color: #007bff; }
        .text-primary-brand { color: #007bff; }
        .bg-dark-blue { background-color: #0d47a1; }
        .btn-brand { background-color: #007bff; color: #fff; }
        .btn-brand:hover { background-color: #0d47a1; color: #fff; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .navbar-brand { font-weight: 700; color: #fff !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-dark-blue">
        <div class="container">
            <a class="navbar-brand" href="/">Учусь.РФ</a>
            <div class="navbar-nav ms-auto">
                @auth
                    <a class="nav-link text-white" href="{{ route('dashboard') }}">Личный кабинет</a>
                    @if(auth()->user()->role === 'admin')
                        <a class="nav-link text-white" href="{{ route('admin.index') }}">Админ-панель</a>
                    @endif
                    <a class="nav-link text-white" href="{{ route('application.create') }}">Подать заявку</a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-light ms-2">Выйти</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container my-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="text-center py-3 text-muted small">© 2026 Учусь.РФ</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>