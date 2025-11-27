<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Penjualan Makanan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
<nav class="navbar navbar-dark bg-dark p-2">
    <a class="navbar-brand" href="/dashboard">Dashboard</a>
    <a class="text-white" href="/makanan">Menu Makanan</a>
    <a class="text-white" href="/pesanan">Pesanan</a>
    <a class="text-white ms-auto" href="/logout">Logout</a>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
