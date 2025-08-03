FROM php:8.2-cli

# Install SQLite extension dependencies
RUN apt-get update && apt-get install -y libsqlite3-dev

# Install SQLite extension
RUN docker-php-ext-install pdo

WORKDIR /var/www/html

COPY . .

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "index.php"]
