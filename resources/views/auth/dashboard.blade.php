
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ShareThings</title>
</head>
<body>

    <h1>Selamat Datang di ShareThings!</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <h3>Halo, {{ auth()->user()->name }}!</h3>

    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role: {{ auth()->user()->role }}</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
