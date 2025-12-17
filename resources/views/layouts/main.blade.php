<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>JobFinder</title>

    {{-- Breeze + Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <header class="bg-white shadow p-4">
        <h2 class="text-xl font-bold">
            JobFinder – Portal Lowongan Kerja Kabupaten Bandung
        </h2>
    </header>

    <nav class="bg-gray-800 p-3">
        <a href="/dashboard" class="text-white mr-4">Dashboard</a>
        <a href="#" class="text-white mr-4">Lowongan</a>
        <a href="#" class="text-white mr-4">Lamaran</a>
        <a href="#" class="text-white mr-4">Profile</a>

        <form action="/logout" method="POST" class="inline">
            @csrf
            <button type="submit" class="text-white">Logout</button>
        </form>
    </nav>

    <main class="p-6">
        @yield('content')
    </main>

    <footer class="bg-white text-center p-4 mt-10">
        © 2025 JobFinder Bandung
    </footer>

</body>
</html>
