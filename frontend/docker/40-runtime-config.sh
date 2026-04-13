#!/bin/sh
set -eu

PLAYGROUND_TITLE="${PLAYGROUND_TITLE:-Piploy Playground}" \
  envsubst '${PLAYGROUND_TITLE}' \
  < /usr/share/nginx/html/runtime-config.template.js \
  > /usr/share/nginx/html/runtime-config.js
