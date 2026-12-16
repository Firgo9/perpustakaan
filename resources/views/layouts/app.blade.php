<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            background: #172554;
            min-height: 100vh;
            padding: 20px;
            color: #ffffff;
        }
        .sidebar a {
            display: block;
            color: #ffffff;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 8px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
        }
        .content {
            padding: 30px;
        }
        .card {
            border: none;
            border-radius: 12px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar d-flex flex-column justify-content-between">
            <div>
                <h4 class="text-white mb-4">📚 Perpustakaan Digital</h4>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}">Data Buku</a>
                <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? 'active' : '' }}">Peminjaman</a>
                
            </div>

            @auth
                <div class="pt-3 border-top border-light border-opacity-25">
                    <div class="fw-bold text-white">{{ Auth::user()->name }}</div>
                    <div class="small text-light opacity-75 mb-3">{{ ucfirst(Auth::user()->role ?? 'User') }}</div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm w-100">Logout</button>
                    </form>
                </div>
            @endauth
        </div>

        <div class="col-md-10 content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if(auth()->user()->role == 'siswa')

    <a href="{{ route('membership.index') }}">
        Membership
    </a>

@endif

         @if(auth()->user()->role == 'admin')

    <a href="{{ route('membership.payments') }}">
        Konfirmasi Membership
    </a>

@endif

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>