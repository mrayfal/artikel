<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Portal Artikel') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .navbar-custom {
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .navbar-custom .nav-link {
            font-weight: 600;
            margin-right: 20px;
            color: #333;
        }
        .navbar-custom .nav-link:hover {
            color: #d9534f;
        }
        .logo-kecil {
            height: 40px;
            object-fit: contain;
        }
    </style>

</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container">

        {{-- LOGO KIRI --}}
        <a class="navbar-brand" href="/">
            <img src="{{ asset('storage/logo.png') }}" class="logo-kecil" alt="Logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarTampilan">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarTampilan">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('artikel.index') }}">Buat Artikel</a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<div>
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
