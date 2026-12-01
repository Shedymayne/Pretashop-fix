#!/bin/bash
stunnel /etc/stunnel/stunnel.conf &
sleep 2
exec /tmp/docker_run.sh
