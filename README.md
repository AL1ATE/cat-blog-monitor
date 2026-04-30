## Описание

Система мониторинга блогов про котов с различных ресурсов

Позволяет:

* добавлять блоги на мониторинг
* периодически получать данные из внешних API (через адаптеры)
* синхронизировать состояние блога и постов
* фиксировать новые посты в виде уведомлений

## Архитектура

Система построена с использованием следующих принципов:

### Adapter Pattern

Каждый внешний ресурс реализует общий интерфейс:

```
CatBlogResourceClientInterface
```

Это позволяет:

* легко добавлять новые ресурсы
* не менять бизнес-логику мониторинга

### Service Layer

Бизнес-логика вынесена в сервисы:

* `BlogMonitoringService` — добавление блога на мониторинг
* `MonitorSingleBlogService` — сценарий одного цикла мониторинга
* `BlogPostSynchronizer` — синхронизация постов блога: создание, обновление и удаление

### DTO

Данные передаются через DTO:

* `AddMonitoredBlogData` — данные для добавления блога на мониторинг
* `BlogMetaData` — meta-информация блога из внешнего ресурса
* `BlogPostData` — пост из внешнего ресурса

### Jobs и очереди

Мониторинг масштабируется через очередь:

* `MonitorBlogJob` — обработка одного блога
* `DispatchDueBlogMonitoringCommand` — постановка задач

## Структура базы данных

### monitored_blogs

```
id
resource_code
external_blog_id
title
rating
cat_name
author
monitoring_frequency_hours
last_monitored_at
next_monitoring_at
```

### blog_posts

```
id
monitored_blog_id
external_post_id
title
text
rating
reactions (JSON)
```


### blog_monitoring_notifications

```
id
monitored_blog_id
new_posts (JSON)
created_at
```

## Логика мониторинга

Один цикл мониторинга:

1. `MonitorSingleBlogService` получает client по `resource_code`
2. Получает meta-информацию и список постов из внешнего ресурса
3. В транзакции обновляет meta-информацию блога
4. Передаёт посты в `BlogPostSynchronizer`
5. `BlogPostSynchronizer`:
   * добавляет новые посты
   * обновляет изменённые посты
   * удаляет посты, которых больше нет во внешнем API
   * возвращает список новых постов для уведомления
6. Создаётся notification с новыми постами
7. Обновляются `last_monitored_at` и `next_monitoring_at`


## Масштабирование

Система рассчитана на десятки тысяч блогов:

* используется поле `next_monitoring_at`
* выборка блогов происходит по индексу
* каждый блог обрабатывается отдельной Job
* можно масштабировать воркеры очереди

## Установка и запуск

### Клонировать проект

```
git clone git@github.com:AL1ATE/cat-blog-monitor.git
```

### Настроить .env

```
cp .env.example .env
```

### Запустить Docker

```
docker compose up -d --build
```

### Установить зависимости

```
docker compose exec app composer install
```

### Перезапустить queue контейнер

```bash
docker compose restart queue
```

Контейнер queue стартует до выполнения composer install,
поэтому после установки зависимостей его нужно перезапустить

### Выполнить миграции

```
docker compose exec app php artisan migrate
```

### Заполнить демо-данные

```
docker compose exec app php artisan db:seed
```

### Запустить мониторинг

```
docker compose exec app php artisan blogs:monitor-due
```

## Scheduler

Для автоматического запуска:

```
docker compose exec app php artisan schedule:run
```

## Добавление нового ресурса

Чтобы добавить новый API:

Создать новый Client:

```
KittyHubClient implements CatBlogResourceClientInterface
```

Реализовать методы:

```
fetchBlogMeta()
fetchBlogPosts()
```

Добавить в Resolver

Логика мониторинга при этом не изменяется

## Как проверить работу системы


### Проверить результат

Открыть Tinker:

```bash
docker compose exec app php artisan tinker
```

#### Проверка постов

```php
App\Models\BlogPost::count();
```


#### Проверка уведомлений

```php
App\Models\BlogMonitoringNotification::count();
```


#### Проверка содержимого уведомлений

```php
App\Models\BlogMonitoringNotification::query()
    ->get(['monitored_blog_id', 'new_posts'])
    ->toArray();
```


### Повторный запуск мониторинга

```bash
docker compose exec app php artisan blogs:monitor-due
```


### Проверка инкрементальной логики

```php
App\Models\BlogMonitoringNotification::latest()
    ->first()
    ->new_posts;
```
