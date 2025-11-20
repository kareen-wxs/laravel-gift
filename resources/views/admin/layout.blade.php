<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Админка - @yield('title')</title>

    @vite(['resources/js/app.js', 'resources/css/app.css'])

    <style>
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <div class="container min-h-screen flex gap-6">

        <!-- Sidebar -->
        <aside class="w-64 bg-white rounded-lg shadow-lg p-6 flex flex-col justify-between">
            <div>
                <div class="text-2xl font-bold mb-6 text-indigo-600">Админка</div>

                <nav>
                    <ul class="space-y-3">
                        <li>
                            <a href="/admin/settings/gift"
                               class="block px-3 py-2 rounded hover:bg-indigo-50 hover:text-indigo-700 transition">
                               Настройки Gift
                            </a>
                        </li>
                        <li>
                            <a href="/admin/gifts"
                               class="block px-3 py-2 rounded hover:bg-indigo-50 hover:text-indigo-700 transition">
                               Список товаров
                            </a>
                        </li>
                        <li>
                            <a href="/"
                               class="block px-3 py-2 rounded hover:bg-indigo-50 hover:text-indigo-700 transition">
                               На сайт
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="mt-6">
                @auth
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="w-full px-3 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                        Выйти
                    </button>
                </form>
                @endauth
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-1 bg-white rounded-lg shadow-lg p-6">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <h1 class="text-3xl font-semibold mb-6">@yield('title')</h1>

            <div class="space-y-6">
                @yield('content')
            </div>
        </main>

    </div>

</body>
</html>
