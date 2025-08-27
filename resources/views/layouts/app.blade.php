<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>
<body class="bg-gradient-to-b from-pink-200 via-pink-300 to-pink-400 min-h-screen text-gray-900">

    {{-- Navbar --}}
    <header class="bg-pink-500/90 backdrop-blur-sm text-white sticky top-0 z-50 shadow-md">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <h1 class="text-2xl font-bold">Portfolio <span class="text-purple-800">NAZWA</span></h1>
            <nav class="space-x-6 font-medium">
                <a href="#home" class="hover:underline">Home</a>
                <a href="#about" class="hover:underline">About</a>
                <a href="#skills" class="hover:underline">Skills</a>
                <a href="#projects" class="hover:underline">Projects</a>
                <a href="#contact" class="hover:underline">Contact</a>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white/80 backdrop-blur-sm mt-12 py-6 text-center shadow-inner">
        <p class="text-pink-700 font-semibold">
            Designed & Developed by Siti Nazwa Amanda &copy; {{ date('Y') }}
        </p>
    </footer>
</body>
</html>
