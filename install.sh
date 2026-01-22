if [ ! -f ".env" ]; then
    cp .env.example .env
    echo ".env файл создан из .env.example"
else
    echo ".env файл уже существует"
fi

sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=pgsql/' .env
sed -i 's/DB_HOST=.*/DB_HOST=db/' .env
sed -i 's/DB_PORT=.*/DB_PORT=5432/' .env
sed -i 's/DB_DATABASE=.*/DB_DATABASE=laravel/' .env
sed -i 's/DB_USERNAME=.*/DB_USERNAME=postgres/' .env
sed -i 's/DB_PASSWORD=.*/DB_PASSWORD=secret/' .env

echo "Настройки базы данных обновлены для PostgreSQL"

echo "Сборка Docker-контейнеров..."
docker-compose build

echo "Запуск Docker-контейнеров..."
docker-compose up -d

echo "Ожидание запуска базы данных..."
sleep 10

echo "Установка зависимостей Composer..."
docker-compose exec app composer install

echo "Генерация ключа приложения..."
docker-compose exec app php artisan key:generate

echo "Выполнение миграций..."
docker-compose exec app php artisan migrate

echo "Установка зависимостей NPM и сборка фронтенда..."
docker-compose exec node npm install
docker-compose exec node npm run build

echo "Установка завершена. Проект доступен по адресу: http://localhost:8000"