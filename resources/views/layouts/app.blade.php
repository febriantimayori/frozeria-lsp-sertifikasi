<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frozeria</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">

        <div class="container py-2">

            <a class="navbar-brand fw-bold"
            href="{{ route('products.index') }}">

                <span class="brand-primary">Frozeria</span>
                <span class="text-muted">Stock</span>

            </a>

            <div class="navbar-nav d-flex flex-row gap-2">

                <a class="nav-link nav-custom
                    {{ request()->routeIs('products.*') ? 'active' : '' }}"
                href="{{ route('products.index') }}">

                    Dashboard

                </a>

                <a class="nav-link nav-custom
                    {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                href="{{ route('categories.index') }}">

                    Kategori

                </a>

                <a class="nav-link nav-custom"
                href="{{ route('help') }}">

                    Bantuan

                </a>

            </div>

        </div>

    </nav>

    <div class="container py-4">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </div>

</body>
</html>