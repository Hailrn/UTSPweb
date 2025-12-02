<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwalism - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#E2DDE7] tracking-[0.09em]">
    @if (Session::get('logged_in') && 
            Session::has('user_details') && 
            ($userDetails['role'] ?? null) !== 'admin')
        @include('components.navbar') 
    @endif
    
    <main class="w-full h-screen">
        @yield('content')
    </main>

    @if (Session::get('logged_in') && 
            Session::has('user_details') && 
            ($userDetails['role'] ?? null) !== 'admin')
        @include('components.footer') 
    @endif

</body>
</html>