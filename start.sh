#!/bin/bash
stunnel /etc/stunnel/stunnel.conf &
sleep 2
if [ -f /tmp/docker_run.sh ]; then
  exec /tmp/docker_run.sh
else
  exec apache2-foreground
fi
