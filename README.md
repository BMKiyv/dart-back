# DART API platform

## First docker setup (local):
- $ cp .env.example .env
- Prepare config file of nginx 'dart-platform-system.conf'
- Add project link in .htaccess
- docker-compose up

## First run (local & staging & production):
- $ cp .env.example .env
- Setup .env with your local settings (database connection, host, etc)
- $ docker-compose exec php composer install
- $ docker-compose exec php artisan migrate
- $ docker-compose exec php artisan db:seed
- $ docker-compose exec php php artisan key:generate
- $ docker-compose exec php php artisan jwt:secret
- $ docker-compose exec php php artisan storage:link
- Add laravel scheduler to cron
- Add queue worker to supervisor (see example in docker/supervisor/queue-worker.conf) or just run for debug:
  - $ docker-compose exec php artisan queue:work --queue=default
  - $ docker-compose exec php artisan queue:work --queue=edr

Good luck!
