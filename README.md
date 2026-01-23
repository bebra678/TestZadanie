### Начало

1. Клонируйте репозиторий:
   ```
   git clone <url-репозитория>
   cd <название-проекта>
   ```

2. Запустите скрипт установки:
   ```
   docker-compose build
   docker-compose up -d
   ```

3. Настройте проект:
   ```
   docker-compose exec app cp .env.example .env
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate
   docker-compose exec node npm install
   docker-compose exec node npm run build
   ```

### Запуск проекта
```
docker-compose up -d
```

### Остановка проекта
```
docker-compose down
```

### Тесты
```
docker-compose exec app php artisan test
```