# Website Uptime Monitor by Rahul Manek

Checks websites every 15 minutes and emails clients when a site goes down.

## Setting up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

## Start app

```bash
php artisan serve
php artisan queue:work
```

## Testing

```bash
php artisan test
```

## Manual check

```bash
php artisan websites:check
```
