Project Overview

This is a Laravel project using:

"""Redis""" for caching

Redis Queue for background jobs


Requirements

PHP ≥ 8.x

Composer

Redis server


Setup & Run

1. Install dependencies:

  composer install

2. Run migrations:

  php artisan migrate

3. Start the server:

  php artisan serve

4. Start the queue worker:  
   php artisan queue:work

