Laravel Gift — Инструкции 


1) Быстрая инструкция:
- Распаковать архив.
- Скопировать `.env.example` в `.env` и заполнить параметры БД и почты.
- Выполнить `composer install` и `npm ci` (если в архиве не включён `vendor`/assets).
- Выполнить `php artisan migrate --seed`.
- Запустить `php artisan serve`.
- Открыть `http://127.0.0.1:8000/gift` и `http://127.0.0.1:8000/admin/login`.

2) Admin credentials (включите в README)
- Email: admin@example.com
- Password: secret

3) Тесты почты (Mailgun sandbox)
- Если не хотите настраивать Mailgun, можно временно поставить `MAIL_MAILER=log`.

5) Короткая демонстрация :
- Страница `/gift`, крутнуть колесо и ввести почту; проверить что письмо отправляется (Mailgun UI / лог файл).
- админ-панель: создать/редактировать/удалить товар и обновить страницу `admin/gift`.
