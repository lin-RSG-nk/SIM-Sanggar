<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SIM-Sanggar</title>
</head>
<body>
    <h1>Dashboard SIM-Sanggar</h1>

    <p>Login berhasil.</p>

    <p>Nama: {{ auth()->user()->name }}</p>
    <p>Username: {{ auth()->user()->username }}</p>
    <p>Role: {{ auth()->user()->role?->name ?? 'Belum ditetapkan' }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>