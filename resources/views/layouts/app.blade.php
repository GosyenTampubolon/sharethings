
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShareThings') - Share More, Earn More</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1f2937;
        }

        nav {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: #16a34a;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .nav-links a {
            text-decoration: none;
            color: #374151;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #16a34a;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
            min-height: 65vh;
        }

        .btn {
            display: inline-block;
            padding: 9px 15px;
            background: #16a34a;
            color: white !important;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: #15803d;
        }

        input, select, textarea {
            max-width: 100%;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        footer {
            text-align: center;
            padding: 25px;
            margin-top: 50px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            background: white;
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-links {
                gap: 12px;
            }

            .container {
                margin-top: 20px;
                padding: 0 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<nav>
    <a href="{{ route('home') }}" class="logo">ShareThings</a>

    <div class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>

        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>

            <a href="{{ route('notifications.index') }}">
                Notifikasi
                @if (auth()->user()->unreadNotifications()->count() > 0)
                    <span style="background:#dc2626;color:white;padding:2px 7px;border-radius:50%;font-size:12px;">
                        {{ auth()->user()->unreadNotifications()->count() }}
                    </span>
                @endif
            </a>

            <a href="{{ route('profile.show') }}">Profil Saya</a>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background:#dc2626;">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn">Daftar</a>
        @endauth
    </div>
</nav>

<main class="container">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer>
    <p>&copy; {{ date('Y') }} ShareThings. Share More, Earn More.</p>
</footer>

@stack('scripts')

</body>
</html>
