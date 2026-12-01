FROM prestashop/prestashop:8.2-apache

RUN sed -i 's/^MinProtocol =.*/MinProtocol = TLSv1.0/' /etc/ssl/openssl.cnf && \
    sed -i 's/^CipherString =.*/CipherString = DEFAULT@SECLEVEL=1/' /etc/ssl/openssl.cnf

COPY isrgrootx1.pem /etc/ssl/certs/isrgrootx1.pem
RUN update-ca-certificates

# Force PrestaShop MySQLi to use SSL with TiDB CA
RUN php -r '$f="/var/www/html/classes/db/DbMySQLi.php"; $c=file_get_contents($f); $c=str_replace("mysqli_init();", "mysqli_init(); mysqli_ssl_set($this->_link, NULL, NULL, \"/etc/ssl/certs/isrgrootx1.pem\", NULL, NULL);", $c); file_put_contents($f, $c);'

CMD ["apache2-foreground"]
