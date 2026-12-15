
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Poppins:wght@700&display=swap" rel="stylesheet">

    <script defer src="{{ asset('sedap/assets/main-Bk9hPEKD.js') }}"></script>
    <script defer src="{{ asset('sedap/assets/index-BuCgEbv7.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('sedap/assets/main-DSZjyfop.css') }}">
</head>
<body class="bg-subtle">

    <div class="lg:grid lg:grid-cols-[var(--sidebar-width)_1fr]">

        @include('partials.admin-sidebar')

        <div class="min-w-0 px-4 pt-6 pb-10 sm:px-6 lg:ps-14 lg:pe-12.5 lg:pt-10.5">

            @include('partials.admin-navbar')

            <main>
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>