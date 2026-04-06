docker run --rm -it -v $(pwd):/app -w /app composer:2 install


docker run --rm -it \
  -v $(pwd):/app \
  -w /app \
  php:8.4-cli \
  php artisan sail:install

./vendor/bin/sail up -d
