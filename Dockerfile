FROM php:8.3-cli

RUN apt-get update && apt-get install -y gcc

WORKDIR /app

COPY . .

RUN gcc main.c -o student

CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-10000}"]
