
- `db/language_portal.sql` — дамп БД (4 таблицы)
- `api/config.php` — подключение к MySQL
- `api/signup.php` — сохранение заявки
- `admin/applications.php` — просмотр заявок (для проверки)
1. Импортировать `db/language_portal.sql` в phpMyAdmin.
2. Настроить доступ к БД в `api/config.php`.
3. Открыть `signup.html`, заполнить форму.
4. Проверить запись в `admin/applications.php`.

- Валидация ФИО (кириллица), телефона (+7(XXX) XXX XX XX), email, выбора курса — на клиенте и на сервере.
- Все поля обязательны, ошибки отображаются под полями.
- Данные пишутся в БД только после успешной валидации (транзакция: clients + applications).