<!DOCTYPE html>
<html lang="hr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cloud')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    @auth
        <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-cloud"></i> Cloud</a>

                <ul class="navbar-nav">
                    @if (auth()->user()->hasRole('super_admin'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.documents') ? 'active' : '' }}"
                                href="{{ route('admin.documents') }}">Sve datoteke</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}"
                                href="{{ route('admin.users') }}">Korisnici</a>
                        </li>
                    @endif
                    @if (auth()->user()->hasRole('user'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('documents.index') ? 'active' : '' }}"
                                href="{{ route('documents.index') }}">Moje datoteke</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
                                href="{{ route('profile') }}">Profil</a>
                        </li>
                    @endif
                </ul>


                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="text-white">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Odjava</button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <main class="container">
        @yield('content')
    </main>
</body>

</html>
