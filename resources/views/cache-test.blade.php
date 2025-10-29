<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cache Test Page</title>
    <link rel="stylesheet" href="{{ url('/cached-css') }}">
</head>
<body>
    <h1>Тестування клієнтського кешування</h1>

    <div class="cached-element">
        <p>Цей елемент стилізований через кешований CSS файл</p>
        <p>Час генерації сторінки: {{ now() }}</p>
    </div>

    <div>
        <h2>Кешоване зображення:</h2>
        <img src="{{ url(path: '/cached-image') }}" alt="Cached Image" style="max-width: 300px;">
    </div>

    <div style="margin-top: 20px;">
        <button onclick="location.reload()">Перезавантажити сторінку</button>
        <button onclick="clearCacheAndReload()">Очистити кеш та перезавантажити</button>
    </div>

    <script>
        function clearCacheAndReload() {
            // Очищаємо кеш браузера
            if ('caches' in window) {
                caches.keys().then(function(names) {
                    for (let name of names) {
                        caches.delete(name);
                    }
                });
            }

            // Примусове перезавантаження
            location.reload(true);
        }

        // Логуємо час завантаження ресурсів
        window.addEventListener('load', function() {
            const entries = performance.getEntriesByType('resource');
            entries.forEach(entry => {
                console.log(`${entry.name}: ${entry.duration}ms, size: ${entry.encodedBodySize || 'unknown'}`);
            });
        });
    </script>
</body>
</html>
