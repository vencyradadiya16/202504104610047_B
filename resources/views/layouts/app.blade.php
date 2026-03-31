<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18]">
    <nav class="p-6 flex justify-between items-center">
        <div>
            <a href="{{ route('expenses.index') }}" class="bg-[#1b1b18] text-white px-4 py-2 rounded hover:bg-gray-800">Expenses</a>
            <a href="/" class="ml-4 text-[#1b1b18] hover:underline">Home</a>
        </div>
        <div>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-[#1b1b18] hover:underline">Logout ({{ Auth::user()->name }})</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="mr-4 text-[#1b1b18] hover:underline">Login</a>
                <a href="{{ route('register') }}" class="text-[#1b1b18] hover:underline">Register</a>
            @endauth
        </div>
    </nav>
    <main class="container mx-auto p-6">
        @yield('content')
    </main>
</body>
</html>
