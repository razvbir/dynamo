FROM php:8.4.13-cli-alpine3.21

WORKDIR /dynamo

COPY . .

CMD ["php", "-f", "src/main.php"]
