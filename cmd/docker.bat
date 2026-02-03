docker exec -it laravel_postgres psql -U laravel_user -d laravel_db

php artisan serve --host=0.0.0.0 --port=8000

cd app

docker exec -it laravel_postgres psql -U laravel_user -d laravel_db
docker exec -it laravel_app_firebase bash

cd vue-project

npm run dev