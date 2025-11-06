<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow+ - Система управління проектами</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .nav-active {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 0.375rem;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-tasks text-xl"></i>
                        <h1 class="text-xl font-bold">TaskFlow+</h1>
                    </div>
                    <div class="hidden md:flex space-x-1">
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded transition-colors {{ request()->is('/') ? 'nav-active' : 'hover:bg-blue-700' }}">
                            <i class="fas fa-home mr-2"></i>Головна
                        </a>
                        <a href="{{ route('projects.index') }}"
                           class="px-3 py-2 rounded transition-colors {{ request()->is('projects*') ? 'nav-active' : 'hover:bg-blue-700' }}">
                            <i class="fas fa-project-diagram mr-2"></i>Проєкти
                        </a>
                        <a href="{{ route('tasks.index') }}"
                           class="px-3 py-2 rounded transition-colors {{ request()->is('tasks*') ? 'nav-active' : 'hover:bg-blue-700' }}">
                            <i class="fas fa-tasks mr-2"></i>Задачі
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="px-3 py-2 rounded transition-colors {{ request()->is('users*') ? 'nav-active' : 'hover:bg-blue-700' }}">
                            <i class="fas fa-users mr-2"></i>Користувачі
                        </a>
                        <a href="{{ route('api.docs') }}"
                           class="px-3 py-2 rounded transition-colors {{ request()->is('api-docs') ? 'nav-active' : 'hover:bg-blue-700' }}">
                            <i class="fas fa-code mr-2"></i>API Docs
                        </a>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="p-2 rounded-md hover:bg-blue-700">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <div id="mobile-menu" class="md:hidden hidden pb-4">
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 rounded transition-colors {{ request()->is('/') ? 'nav-active' : 'hover:bg-blue-700' }}">
                        <i class="fas fa-home mr-2"></i>Головна
                    </a>
                    <a href="{{ route('projects.index') }}"
                       class="px-3 py-2 rounded transition-colors {{ request()->is('projects*') ? 'nav-active' : 'hover:bg-blue-700' }}">
                        <i class="fas fa-project-diagram mr-2"></i>Проєкти
                    </a>
                    <a href="{{ route('tasks.index') }}"
                       class="px-3 py-2 rounded transition-colors {{ request()->is('tasks*') ? 'nav-active' : 'hover:bg-blue-700' }}">
                        <i class="fas fa-tasks mr-2"></i>Задачі
                    </a>
                    <a href="{{ route('users.index') }}"
                       class="px-3 py-2 rounded transition-colors {{ request()->is('users*') ? 'nav-active' : 'hover:bg-blue-700' }}">
                        <i class="fas fa-users mr-2"></i>Користувачі
                    </a>
                    <a href="{{ route('api.docs') }}"
                       class="px-3 py-2 rounded transition-colors {{ request()->is('api-docs') ? 'nav-active' : 'hover:bg-blue-700' }}">
                        <i class="fas fa-code mr-2"></i>API Docs
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">TaskFlow+</h3>
                    <p class="text-gray-400">Система управління проектами та задачами для ефективної командної роботи.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Навігація</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Головна</a></li>
                        <li><a href="{{ route('projects.index') }}" class="hover:text-white transition-colors">Проєкти</a></li>
                        <li><a href="{{ route('tasks.index') }}" class="hover:text-white transition-colors">Задачі</a></li>
                        <li><a href="{{ route('users.index') }}" class="hover:text-white transition-colors">Користувачі</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">API</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('api.docs') }}" class="hover:text-white transition-colors">Документація API</a></li>
                        <li><a href="/api/test" class="hover:text-white transition-colors">Тест API</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; 2024 TaskFlow+. Всі права захищено.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobile-menu');
            const button = document.getElementById('mobile-menu-button');

            if (!menu.contains(event.target) && !button.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
