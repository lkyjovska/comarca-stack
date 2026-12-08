# LAMP "a mano" sobre Debian: Apache + PHP + extensión de MariaDB.
FROM debian:trixie-slim

RUN apt-get update \
 && apt-get install -y --no-install-recommends apache2 libapache2-mod-php php-mysql \
 && rm -rf /var/lib/apt/lists/* \
 && rm -f /var/www/html/index.html

# Que Apache pase las variables de entorno del contenedor a PHP
RUN echo 'PassEnv DB_HOST DB_NAME DB_USER DB_PASS' > /etc/apache2/conf-available/comarca-env.conf \
 && a2enconf comarca-env \
 && echo 'ServerName comarca' >> /etc/apache2/apache2.conf

COPY src/ /var/www/html/
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
CMD ["apache2ctl", "-D", "FOREGROUND"]
