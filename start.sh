echo "Запуск Docker-контейнеров..."
docker-compose up -d

echo "Ожидание запуска базы данных..."
sleep 10

echo "Выполнение миграций..."
docker-compose exec app php artisan migrate

echo "Проект запущен и доступен по адресу: http://localhost:8000"