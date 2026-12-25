#!/bin/sh
set -eu

# Ensure EFS mount point for wp-content/uploads is writable by www-data
if [ -d /var/www/html/wp-content/uploads ]; then
    chown www-data:www-data /var/www/html/wp-content/uploads 2>/dev/null || true
fi

# In local development mode, re-enable OPcache timestamp validation for instant code edits
if [ "${WP_ENV:-production}" = "development" ]; then
    sed -i 's/opcache.validate_timestamps=0/opcache.validate_timestamps=1/' /usr/local/etc/php/conf.d/95-opcache-jit.ini || true
fi

exec "$@"
