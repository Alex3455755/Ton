# TON Music — Установка

## Требования
- OSPanel запущен (PHP 8.1, MySQL)
- Node.js установлен

## Шаги установки

### 1. Создай базу данных
В HeidiSQL или phpMyAdmin создай БД: `ton_music`

### 2. Настрой .env
Файл `.env` уже создан. Проверь параметры БД:
```
DB_PORT=3307       # порт MySQL в OSPanel
DB_DATABASE=ton_music
DB_USERNAME=root
DB_PASSWORD=       # обычно пустой в OSPanel
```

### 3. Установи PHP зависимости (через OSPanel терминал)
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### 4. Запусти сервер
```bash
php artisan serve
```
Открой: http://localhost:8000

### 5. (Опционально) Пересборка фронтенда
```bash
npm run build
# или для разработки:
npm run dev
```

## Тестовый аккаунт
- Email: admin@ton.music
- Пароль: password

## Загрузка музыки
После входа администратора можно загружать треки через API:
POST /api/songs (с файлом .mp3 и обложкой)
