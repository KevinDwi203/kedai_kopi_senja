<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kedai Kopi Senja</title>
    @vite('resources/css/app.css')
</head>
<body>

    @include('components.sidebar')

    <div class="ml-64 min-h-screen flex flex-col">

        @include('components.navbar')

        <main class="flex-1 p-6 min-w-0">
            @yield('content')
        </main>

    </div>

</body>
</html>