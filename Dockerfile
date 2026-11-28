FROM prestashop/prestashop:8.2-apache
RUN sed -i 's/^MinProtocol =.*/MinProtocol = TLSv1.0/' /etc/ssl/openssl.cnf && \
    sed -i 's/^CipherString =.*/CipherString = DEFAULT@SECLEVEL=1/' /etc/ssl/openssl.cnf
