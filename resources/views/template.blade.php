<!doctype html>
<html lang="fr">
<head>
    <title>ISI Burger</title>
    <style>
        body{
            font-family: Arial;
            margin: 0;
            background: #f4f4f4;
        }
        .navbar{
            background: #222;
            padding: 15px;
        }
        .navbar a{
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: bold;
        }
        .navbar a:hover{
            color: #ff9800;
        }
        .container{
            padding: 40px;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td{
            padding: 10px;
            border:1px solid #ddd;
        }
        th{
            background: #333;
            color: white;
        }
        .btn{
            background: #ff9800;
            padding: 8px 12px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover{
            background: #e68900;
        }
    </style>
</head>

<body>

    <div class="navbar">
            <a href="/admin">Dashboard</a>
            <a href="/burgers">Burgers</a>
            <a href="/orders">Commandes</a>
            <a href="/payments">Paiements</a>
    </div>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
