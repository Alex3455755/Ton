@echo off
echo === TON Music Setup ===
echo.
echo Используется PHP из OSPanel...
echo ВАЖНО: Запусти OSPanel перед этим скриптом!
echo.

set PHP=W:\modules\php\PHP_8.1\php.exe

echo [1/4] Генерация ключа приложения...
%PHP% artisan key:generate

echo.
echo [2/4] Применение миграций...
%PHP% artisan migrate --seed --force

echo.
echo [3/4] Создание символической ссылки для хранилища...
%PHP% artisan storage:link

echo.
echo [4/4] Готово! Запускаем сервер...
echo Приложение доступно по адресу: http://localhost:8000
echo.
echo Тестовый аккаунт:
echo   Email:  admin@ton.music
echo   Пароль: password
echo.
%PHP% artisan serve

pause
