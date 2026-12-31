# Campus Events

Name: mohammed yousf bn hlal-4957

A small Laravel website that lists campus events. You can add, view, edit and delete
events and categories, and filter events by category.

## How to run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000

## Screenshots

![Events list](screenshots/events-list.png)
![Event form](screenshots/event-form.png)