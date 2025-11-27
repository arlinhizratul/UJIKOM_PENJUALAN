<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
<head>
    <!-- Bootstrap -->
    <title>Aplikasi Kasir Donat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <style>
        body { background: #f1f2f7; }
        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #2f4050;
            padding-top: 20px;
            color: white;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #1ab394;
        }
        .content {
            margin-left: 240px;
            padding: 20px;
        }
        .small-box {
            border-radius: 5px;
            padding: 20px;
            color: white;
        }
        .small-box .inner h3 {
            font-size: 32px;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4 class="text-center">ADMIN</h4>
        <a href="/dashboard">Dashboard</a>
        <a href="/menu">Menu</a>
        <a href="/pesanan">Pesanan</a>
        <a href="/detail-pesanan">Detail Pesanan</a>
        <a href="/user">User</a>
        <a href="/pelayan/logout">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</body>
</html>
