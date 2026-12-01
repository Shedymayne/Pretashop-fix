FROM prestashop/prestashop:8.2-apache
USER root

RUN docker-php-ext-install mysqli pdo_mysql

RUN curl -o /etc/ssl/certs/isrgrootx1.pem https://letsencrypt.org/certs/isrgrootx1.pem
COPY isrgrootx1.pem /etc/ssl/certs/isrgrootx1.pem

COPY patch.php /tmp/patch.php

COPY test.php /var/www/html/test.php
COPY check.php /var/www/html/check.php
CMD ["sh", "-c", "php /tmp/patch.php; exec apache2-foreground"]
