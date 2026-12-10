## Laravel Monolog MySQL Handler.

This package will log errors into MySQL database instead `storage/log/laravel.log` file.

**Compatible with Laravel 10, 11, and 12.**

### Installation

~~~
composer require itelmenko/laravel-mysql-logger
~~~

If you wish to change default table name to write the log into or database connection use following definitions in your .env file

~~~
DB_LOG_TABLE=logs
DB_LOG_CONNECTION=mysql
~~~

Publish config using Laravel Artisan CLI.

~~~
php artisan vendor:publish
~~~

Migrate tables.

~~~
php artisan migrate
~~~

## Using

### In config/logging.php
```php
<?php
    // [...]

    'channels' => [
        'stack' => [
            'driver' => 'stack',
            'channels' => ['mysql'],
        ],

        // [...]

        'mysql' => [
            'driver' => 'custom',
            'via' => ITelmenko\Logger\Laravel\Logging\MySQLLogger::class,
            'connection' => env('DB_LOG_CONNECTION'),
            'table' => env('DB_LOG_TABLE'),
            'fallback_stream' => 'php://stderr', // optional
            'name' => 'my.channel' // optional
        ],
    ],
```

### Somewhere in your application

```php
Log::channel('mysql')->info('Something happened!');
```

When `fallback_stream` is configured, a failed MySQL write is sent to that
stream instead. Successful writes are not duplicated. If both handlers fail,
the logging failure is suppressed so it does not interrupt application code.
Fallback records are not automatically copied back into MySQL. When the
option is omitted, the original MySQL-only behavior is preserved.

## TODO

* ~~Change `$table->bigIncrements('id')` to something like ULID~~
* ~~Change root namespace to~~ `ITelmenko`
* ~~Remove `extra` fields from model~~
* ~~Remove updated_at?~~
* ~~Add microseconds for created_at~~
* Update version and readme.md (about a changing of migration, about vendor:publish)
* Add `php doc`
* Add phpcs

