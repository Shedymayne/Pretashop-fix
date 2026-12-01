FROM prestashop/prestashop:8.2-apache
RUN apt-get update && apt-get install -y stunnel4 && rm -rf /var/lib/apt/lists/* \
 && printf 'pid = /tmp/stunnel.pid\nforeground = yes\n[tidb]\nclient = yes\naccept = 127.0.0.1:3306\nconnect = gateway01.ap-northeast-1.prod.aws.tidbcloud.com:4000\n' > /etc/stunnel/stunnel.conf \
 && printf '#!/bin/bash\nstunnel /etc/stunnel/stunnel.conf &\nsleep 2\nif [ -f /tmp/docker_run.sh ]; then exec /tmp/docker_run.sh; else exec apache2-foreground; fi\n' > /tmp/start.sh \
 && chmod +x /tmp/start.sh
CMD ["/tmp/start.sh"]
