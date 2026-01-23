#!/bin/bash

echo "Установка проекта..."

echo "Сборка Docker-образов..."
docker-compose build

echo "Запуск контейнеров..."
docker-compose up -d

echo "Ожидание запуска контейнеров..."
sleep 10

echo "Установка зависимостей PHP..."
docker-compose exec app composer install

echo "Копирование .env файла..."
docker-compose exec app cp .env.example .env

echo "Генерация ключа приложения..."
docker-compose exec app php artisan key:generate

echo "Выполнение миграций и заполнение базы данных..."
docker-compose exec app php artisan migrate --seed

echo "Установка зависимостей JavaScript..."
docker-compose exec app npm install

echo "Сборка фронтенда..."
docker-compose exec app npm run build

echo "Установка прав на директории..."
docker-compose exec app chmod -R 777 storage bootstrap/cache

echo "Готово! Проект установлен и запущен."
echo "Откройте http://localhost:3000 в браузере."