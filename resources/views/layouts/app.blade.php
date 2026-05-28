<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RENI (Rental Iphone)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

<nav class="bg-white shadow-md">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="/" class="text-2xl font-bold text-blue-600">RENI (Rental Iphone)</a>

        <div class="flex gap-4 items-center">
            <a href="/catalog" class="text-gray-600 hover:text-gray-900">Catalog</a>

            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">Admin Dashboard</a>
                    <a href="{{ route('admin.bookings.index') }}" class="text-gray-600 hover:text-gray-900">Bookings</a>
                    <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-900">Products</a>
                @else
                    <a href="{{ route('booking.index') }}" class="text-gray-600 hover:text-gray-900">My Bookings</a>
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                @endif

                <div class="flex items-center gap-3">
                    <span class="text-gray-600">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Logout</button>
                    </form>
                </div>
            @else
                <a href="{{ route('register') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Register</a>
                <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Login</a>
            @endauth
        </div>
    </div>
</nav>

<main class="flex-1">
    @yield('content')
</main>

<footer class="bg-gray-900 text-white mt-auto py-8">
    <div class="container mx-auto px-4 text-center">
        <p>2026 - RENI</p>
        <p class="text-gray-400 text-sm mt-2">Quality devices • Affordable prices • Secure transactions</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
