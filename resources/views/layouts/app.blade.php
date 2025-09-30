<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        {{-- Navbar --}}
        <nav class="bg-white shadow p-4">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <h1 class="text-xl font-bold text-blue-600">POS System</h1>
            </div>
        </nav>

        {{-- Page Content --}}
        <main class="p-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
