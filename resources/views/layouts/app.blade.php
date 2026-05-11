<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frozeria</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <nav class="py-4">
        <div class="container">
            <div class="glass-nav px-4 py-1">
                <div class="d-flex align-items-center justify-content-between">
                    {{-- Logo --}}
                    <a class="navbar-brand fw-bold m-0"
                        href="{{ route('products.index') }}">
                            <div class="d-flex flex-column">
                                <span class="brand-primary">
                                    ❄ FrozeriaStock
                                </span>
                                <small class="brand-subtitle">
                                    Frozen Food Inventory
                                </small>
                            </div>
                        </a>
                    {{-- Menu --}}
                    <div class="d-flex gap-4 align-items-center">
                        <a class="nav-modern
                        {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            Dashboard
                        </a>
                        <a class="nav-modern
                        {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                            href="{{ route('categories.index') }}">
                            Kategori
                        </a>
                    </div>
                    {{-- Button --}}
                    <a href="{{ route('help') }}" class="btn btn-help px-4">
                        Bantuan
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="container-content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>

</body>
</html>