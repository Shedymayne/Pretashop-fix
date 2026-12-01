FROM prestashop/prestashop:8.2-apache
RUN apt-get update && apt-get install -y stunnel4 socat && rm -rf /var/lib/apt/lists/*
COPY stunnel.conf /etc/stunnel/stunnel.conf
COPY start.sh /tmp/start.sh
RUN chmod +x /tmp/start.sh
CMD ["/tmp/start.sh"]
