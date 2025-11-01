<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow+</title>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-xl font-bold">TaskFlow+</h1>
                    <div class="flex space-x-4">
                        <a href="{{ route('dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Головна</a>
                        <a href="{{ route('projects.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Проєкти</a>
                        <a href="{{ route('tasks.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Задачі</a>
                        <a href="{{ route('users.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Користувачі</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white py-4 mt-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2024 TaskFlow+. Система управління проектами</p>
        </div>
    </footer>
</body>
</html>
