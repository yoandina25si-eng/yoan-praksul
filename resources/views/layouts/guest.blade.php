
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Furniro')</title>

    <link rel="stylesheet" href="{{ asset('guest/_next/static/chunks/10iiy7rzblppm.css') }}">
    <link rel="stylesheet" href="{{ asset('guest/_next/static/chunks/2im8cmaz7xh7z.css') }}">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #333;
            background: white;
        }
        a { text-decoration: none; color: inherit; }
        .navbar {
            height: 85px;
            padding: 0 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
        }
        .brand {
            font-size: 27px;
            font-weight: bold;
            color: #000;
        }
        .nav-links {
            display: flex;
            gap: 35px;
            list-style: none;
            padding: 0;
        }
        .nav-links a:hover { color: #b88e2f; }
        .footer {
            background: #f9f1e7;
            padding: 35px 6%;
            margin-top: 60px;
            color: #666;
        }
        .gold-button {
            display: inline-block;
            background: #b88e2f;
            color: white;
            padding: 15px 35px;
            border: 0;
            cursor: pointer;
            font-weight: bold;
        }
        .form-section {
            background: #f9f1e7;
            padding: 65px 20px;
            min-height: 550px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-card {
            background: white;
            width: 100%;
            max-width: 460px;
            padding: 40px;
        }
        .form-card h1 {
            text-align: center;
            margin-top: 0;
        }
        .form-card label {
            display: block;
            margin: 18px 0 8px;
        }
        .form-card input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-card button { width: 100%; margin-top: 25px; }
        @media(max-width:600px) {
            .navbar { padding: 15px; height: auto; flex-wrap: wrap; }
            .nav-links { gap: 15px; }
            .form-card { padding: 25px; }
        }
    </style>
</head>
<body>

    @include('partials.guest-navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.guest-footer')

</body>
</html>
