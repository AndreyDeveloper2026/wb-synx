# WB Sync

Laravel-приложение для синхронизации данных Wildberries API с локальной базой данных MySQL.

## Описание проекта

Проект получает данные из внешнего API Wildberries и сохраняет их в локальную базу данных.

Синхронизация выполняется асинхронно через Laravel Queue.

Основные сущности:

* Orders — заказы
* Sales — продажи
* Stocks — остатки товаров
* Incomes — поставки

Данные сохраняются в MySQL.

---

## Архитектура

Основной поток работы:

```
Laravel Command
        |
        v
Dispatch Job
        |
        v
Redis Queue
        |
        v
Queue Worker
        |
        v
ApiClient
        |
        v
Wildberries API
        |
        v
MySQL Database
```

---

## Команды синхронизации

Все команды только создают задачи в очереди.

### Заказы

```bash
php artisan app:sync-orders
```

Создает:

```
App\Jobs\SyncOrdersJob
```

---

### Продажи

```bash
php artisan app:sync-sales
```

Создает:

```
App\Jobs\SyncSalesJob
```

---

### Остатки

```bash
php artisan app:sync-stocks
```

Создает:

```
App\Jobs\SyncStocksJob
```

---

### Поставки

```bash
php artisan app:sync-incomes
```

Создает:

```
App\Jobs\SyncIncomesJob
```

---

## Очередь Laravel

Для обработки задач необходимо запустить worker:

```bash
php artisan queue:work
```

Worker:

* берет задачи из Redis;
* выполняет API запросы;
* сохраняет данные в MySQL;
* автоматически запускает следующие страницы.

---

## Пагинация

API Wildberries возвращает данные страницами.

Каждый Job:

1. Загружает текущую страницу.
2. Сохраняет данные.
3. Проверяет `last_page`.
4. Создает следующий Job.

Пример:

```
Page 1 completed
Page 2 completed
Page 3 completed
...
```

Это позволяет синхронизировать большие объемы данных без долгого одного процесса.

---

## Обработка ошибок

Jobs имеют настройки:

```php
public int $tries = 5;

public int $backoff = 60;
```

При ошибке:

* задача повторяется до 5 раз;
* между попытками задержка 60 секунд.

---

## Docker окружение

Используются контейнеры:

```
wb-sync-app
```

Laravel + PHP

```
wb-sync-nginx
```

Web сервер

```
wb-sync-mysql
```

MySQL база данных

```
wb-sync-redis
```

Очередь Laravel

---

## База данных

Настройки подключения:

```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=wb_sync
DB_USERNAME=wb_user
DB_PASSWORD=password
```

---

## Создание дампа базы данных

Дамп базы хранится в корне проекта:

```
/var/www/html/wb-sync/wb_sync_backup.sql
```

Создание дампа:

```bash
sudo sh -c 'docker exec wb-sync-mysql mysqldump \
-u wb_user \
-ppassword \
--single-transaction \
--no-tablespaces \
wb_sync \
> /var/www/html/wb-sync/wb_sync_backup.sql'
```

Проверка:

```bash
ls -lh wb_sync_backup.sql
```

---

## Восстановление базы из дампа

Импорт:

```bash
docker exec -i wb-sync-mysql mysql \
-u wb_user \
-ppassword \
wb_sync < wb_sync_backup.sql
```

---

## Проверка данных

Через Laravel Tinker:

```bash
php artisan tinker
```

Примеры:

```php
Order::count();

Sale::count();

Stock::count();

Income::count();
```

---

## Очистка очереди

Если нужно удалить ожидающие задачи:

```bash
php artisan queue:clear
```

Перезапуск worker:

```bash
php artisan queue:restart
```

---

## Текущий статус проекта

Реализовано:

 API клиент
 Docker окружение
 MySQL хранение данных
 Redis Queue
 Асинхронная синхронизация через Jobs
 Пагинация API
 Повтор задач при ошибках
 Дамп базы данных

Проект готов к дальнейшему подключению планировщика Laravel Scheduler для автоматической синхронизации.
