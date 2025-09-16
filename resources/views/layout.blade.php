<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex flex-col items-center min-h-screen text-white
    bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-700">

    <!-- Top Heading -->
    <h1 class="text-4xl font-extrabold mt-8 drop-shadow-lg">@yield('heading')</h1>

    <!-- Navigation Choices -->
    <div class="mt-6 space-x-6">
        @if (!Request::is('/'))
            <a href="{{ url('/') }}" class="px-4 py-2 bg-white text-blue-700 font-semibold rounded-lg shadow-md hover:bg-blue-100">Home</a>
        @endif

        @if (!Request::is('about'))
            <a href="{{ url('/about') }}" class="px-4 py-2 bg-white text-blue-700 font-semibold rounded-lg shadow-md hover:bg-blue-100">About</a>
        @endif

        @if (!Request::is('contact'))
            <a href="{{ url('/contact') }}" class="px-4 py-2 bg-white text-blue-700 font-semibold rounded-lg shadow-md hover:bg-blue-100">Contact</a>
        @endif
    </div>

    <!-- Page Content -->
    <div class="mt-12 w-11/12 md:w-4/5">
        @yield('content')
    </div>

</body>
</html>
