<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | HireHub</title>
</head>
<body>

    <nav>
        <a href="/">HireHub</a>
        <a href="/jobs">Jobs</a>
        <a href="/companies">Companies</a>
    </nav>

    <hr>

    <main>
        @yield('content')
    </main>

    <hr>

    <footer>
        <p>Copyright 2026 HireHub</p>
    </footer>

</body>
</html>