FROM prestashop/prestashop:8.2-apache
USER root

RUN docker-php-ext-install mysqli pdo_mysql

RUN curl -o /etc/ssl/certs/isrgrootx1.pem https://letsencrypt.org/certs/isrgrootx1.pem
COPY isrgrootx1.pem /etc/ssl/certs/isrgrootx1.pem

# Fix for TiDB SSL
RUN sed -i "s/\$this->link = @mysqli_connect/\$this->link = @mysqli_connect/" /var/www/html/classes/db/DbMySQLi.php || true

COPY test.php /var/www/html/test.php
CMD ["apache2-foreground"]
