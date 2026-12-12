# PHP com pdo_pgsql para a experiência de concorrência com PostgreSQL (docs/qa/concorrencia-matching.md).
FROM composer:2
RUN apk add --no-cache libpq \
 && apk add --no-cache --virtual .build-deps postgresql-dev \
 && docker-php-ext-install pdo_pgsql \
 && apk del .build-deps
