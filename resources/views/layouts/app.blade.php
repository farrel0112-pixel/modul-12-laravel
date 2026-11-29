<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Data Master</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }
        nav {
            background: #222;
            padding: 15px;
            margin-bottom: 25px;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #eee;
        }
        a, button {
            cursor: pointer;
        }
    </style>
</head>
<body>

    @include('layouts.nav')

    <main>
        @yield('content')
    </main>

</body>
</html>
