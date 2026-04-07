#!/bin/sh

cd /app
composer update --no-scripts
php artisan config:cache
php artisan config:clear

case "$DEPLOY_MODE" in
  bootstrap)
    echo "bootstrapping DB"
    php artisan migrate:fresh --seed
    ;;

  migrate)
    echo "migrating DB"
    php artisan migrate
    ;;

  *)
    echo "launching as is"
    ;;
esac

chown -R apache:apache /app

/usr/sbin/httpd -DFOREGROUND
