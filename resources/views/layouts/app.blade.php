
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Operasional Laundry')</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    @include('partials.navbar')

    <div class="app-container">

        @include('partials.sidebar')

        <main class="main-content">
            @yield('content')
        </main>

    </div>

</body>
</html>
