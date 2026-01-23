### Начало

# Каталог товаров на Laravel 10 + Vue.js 3 + Inertia.js + PostgreSQL

Проект представляет собой каталог товаров с административной панелью, реализованный на Laravel 10, Vue.js 3 (Composition API), Inertia.js и PostgreSQL.

## Установка и запуск

### С использованием Docker

1. Клонируйте репозиторий:
   ```
   git clone <url-репозитория>
   cd <название-проекта>
   ```

2. Запустите скрипт установки:
   - Для Windows: `install.bat`
   - Для Linux/Mac: `./install.sh`

3. Откройте http://localhost:3000 в браузере

### Ручная установка с Docker

1. Соберите Docker-образы:
   ```
   docker-compose build
   ```

2. Запустите контейнеры:
   ```
   docker-compose up -d
   ```

3. Установите зависимости PHP:
   ```
   docker-compose exec app composer install
   ```

4. Скопируйте файл `.env.example` в `.env`:
   ```
   docker-compose exec app cp .env.example .env
   ```

5. Сгенерируйте ключ приложения:
   ```
   docker-compose exec app php artisan key:generate
   ```

6. Выполните миграции и заполните базу данных:
   ```
   docker-compose exec app php artisan migrate --seed
   ```

7. Установите зависимости JavaScript и соберите фронтенд:
   ```
   docker-compose exec app npm install
   docker-compose exec app npm run build
   ```

8. Установите правильные права на директории:
   ```
   docker-compose exec app chmod -R 777 storage bootstrap/cache
   ```

### Запуск проекта
```
docker-compose up -d
```

### Остановка проекта
```
docker-compose down
```

## Доступ к административной панели

- URL: http://localhost:3000/login
- Email: admin@admin.com
- Пароль: 123321

### Тесты
```
docker-compose exec app php artisan test
```