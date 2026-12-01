FROM prestashop/prestashop:8.2-apache
USER root

RUN docker-php-ext-install mysqli pdo_mysql

RUN curl -o /etc/ssl/certs/isrgrootx1.pem https://letsencrypt.org/certs/isrgrootx1.pem
COPY isrgrootx1.pem /etc/ssl/certs/isrgrootx1.pem

COPY patch.php /tmp/patch.php
COPY start.sh /tmp/start.sh
RUN chmod +x /tmp/start.sh

COPY test.php /var/www/html/test.php
CMD ["/tmp/start.sh"]
