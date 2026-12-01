FROM prestashop/prestashop:8.2-apache

RUN sed -i 's/^MinProtocol =.*/MinProtocol = TLSv1.0/' /etc/ssl/openssl.cnf && sed -i 's/^CipherString =.*/CipherString = DEFAULT@SECLEVEL=1/' /etc/ssl/openssl.cnf

COPY isrgrootx1.pem /etc/ssl/certs/isrgrootx1.pem

RUN update-ca-certificates

RUN sed -i '/mysqli_init();/a \    mysqli_ssl_set($this->_link, NULL, NULL, "/etc/ssl/certs/isrgrootx1.pem", NULL, NULL);' /var/www/html/classes/db/DbMySQLi.php
COPY test.php /var/www/html/test.php

CMD ["apache2-foreground"]
