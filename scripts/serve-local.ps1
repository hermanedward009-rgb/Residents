# Windows: plain "php artisan serve" can drop APP_KEY in the built-in server (500 on /login).
Set-Location $PSScriptRoot\..
php artisan serve --host=127.0.0.1 --port=8000 --no-reload @args