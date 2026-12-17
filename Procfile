web: vendor/bin/heroku-php-apache2 public/
release: php -r "if (getenv('DATABASE_URL') || getenv('DB_CONNECTION')) { passthru('php artisan migrate --force', \$c); exit(\$c); }"
