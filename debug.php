<?php

echo "Проверка настроек Laravel и Inertia.js\n\n";

// Проверка маршрутов
echo "Маршруты:\n";
exec('docker-compose exec app php artisan route:list', $routes);
print_r($routes);

// Проверка конфигурации Inertia
echo "\nКонфигурация Inertia:\n";
if (file_exists('config/inertia.php')) {
    echo "Файл config/inertia.php существует\n";
} else {
    echo "Файл config/inertia.php не существует\n";
}

// Проверка middleware
echo "\nMiddleware для Inertia:\n";
if (file_exists('app/Http/Middleware/HandleInertiaRequests.php')) {
    echo "Файл app/Http/Middleware/HandleInertiaRequests.php существует\n";
} else {
    echo "Файл app/Http/Middleware/HandleInertiaRequests.php не существует\n";
}

// Проверка наличия компонентов Vue
echo "\nКомпоненты Vue:\n";
if (file_exists('resources/js/Pages/Welcome.vue')) {
    echo "Файл resources/js/Pages/Welcome.vue существует\n";
} else {
    echo "Файл resources/js/Pages/Welcome.vue не существует\n";
}

// Проверка сборки Vite
echo "\nСборка Vite:\n";
if (file_exists('public/build/manifest.json')) {
    echo "Файл public/build/manifest.json существует\n";
} else {
    echo "Файл public/build/manifest.json не существует\n";
}