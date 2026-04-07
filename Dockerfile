FROM 482937107345.dkr.ecr.us-west-2.amazonaws.com/dkr_laravel:master-2022.03.24.40

WORKDIR /app
COPY ./ /app
COPY ./env.docker /app/.env
COPY ./run.sh /run.sh

VOLUME /app/bootstrap/cache
VOLUME /app/storage/app
VOLUME /app/storage/logs
VOLUME /app/storage/framework/cache
VOLUME /app/storage/framework/sessions
VOLUME /app/storage/framework/views
VOLUME /app/vendor

RUN chown -R www-data:www-data /app/storage && chown -R www-data:www-data /app/vendor && chown -R www-data:www-data /app/bootstrap && chown -R www-data:www-data /app/run.sh && chown -R www-data:www-data /app/public
RUN DB_SECRETMANAGER_SECRETID=dummy APP_ENV=local composer install -v

CMD [ "/run.sh" ]
