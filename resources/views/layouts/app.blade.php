<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    @vite('resources/css/app.css', 'resources/js/app.js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-gray-900 text-white p-5">
            <h1 class="text-xl font-bold mb-6">dashboard</h1>
            <ul class="space-y-3">
                <li class="block text-white">
                    <a href="/" class="blok text-white">home</a>
                </li>
                <li class="block text-white ">
                    <a href="{{ route('genre.index') }}" class="blok text-white ">genre</a>
                </li>
                <li class="block text-white ">
                    <a href="{{ route('penulis.index') }}" class="blok text-white ">author</a>
                </li>
                <li class="block text-white ">
                    <a href="{{ route('books.index') }}" class="blok text-white ">books</a>
                </li>
            </ul>

        </aside>

        <div class="flex-1 flex flex-col">

        

        <nav class="bg-white shadow p-4 flex justify-between">
            <p>Welcome, <span>{{ Auth::user()->name }}</span></p>
            <a href="{{ route('logout') }}" class="text-red-500">logout</a>
        </nav>

        <main class="p-6">
            @yield('content')
        </main>

            </div>
    </div>

   <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</html>
</body>