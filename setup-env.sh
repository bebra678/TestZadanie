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

php artisan key:generate
echo "Ключ приложения сгенерирован"

echo "Настройка окружения завершена"