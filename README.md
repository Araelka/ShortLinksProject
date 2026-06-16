# URL Shortener API

Небольшой REST API сервис для сокращения ссылок на базе Laravel 11.

## Требования
- Laravel 11.
- PHP 8.1 или выше
- Composer
- MySql

## Установка и запуск

1. **Клонируйте репозиторий и перейдите в директорию проекта:**
   - git clone https://github.com/Araelka/ShortLinksProject
   - cd ShortLinksProject

2. **Установите зависимости PHP:**
    - composer install

3. **Настройте окружение:**
    Скопируйте .env.example в .env и сгенерируйте ключ приложения:
    - cp .env.example .env
    - php artisan key:generate

4. **Подготовьте базу данных:**
    В .env измените переменные DB_*
    Запустите мигарции:
    - php artisan migrate

4. **Запустите локальный сервер:**
    - php artisan serve
    
