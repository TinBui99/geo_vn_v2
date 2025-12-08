FROM yiisoftware/yii2-php:8.2-apache

WORKDIR /app
#COPY . /app/vcb
# Change document root for Apache
RUN sed -i -e 's|/app/web|/app/backend/web|g' /etc/apache2/sites-available/000-default.conf

COPY --chown=www-data:www-data . /app
#COPY --from=composer-init /app/vendor /app/vendor

RUN mkdir -p /app/vcb/data/document/export_data_temp
RUN mkdir -p /app/vcb/data/logs/console
RUN chmod -R 777 /app/vcb/data/
