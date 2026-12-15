<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | LocalKart</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @include('includes.navbar')

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <p>LocalKart Groceries</p>
        <p>Fresh essentials for everyday living.</p>
        <p>&copy; 2026 LocalKart. All rights reserved.</p>
    </footer>

</body>

</html>