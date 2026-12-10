<?php
namespace ITelmenko\Logger\Laravel\Logging;

use Exception;
use ITelmenko\Logger\Monolog\Handler\ExceptionsProcessor;
use Monolog\Logger;
use Monolog\Handler\FallbackGroupHandler;
use Monolog\Handler\StreamHandler;
use ITelmenko\Logger\Monolog\Handler\MysqlHandler;

class MySQLLogger
{
    /**
     * Create a custom Monolog instance.
     *
     * @param  array $config
     * @return Logger
     * @throws Exception
     */
    public function __invoke(array $config)
    {
        $channel = $config['name'] ?? config('app.env');
        $monolog = new Logger($channel);
        $handler = new MysqlHandler();
        $handler->pushProcessor(new ExceptionsProcessor);
        if (isset($config['fallback_stream']) && is_string($config['fallback_stream']) && $config['fallback_stream'] !== '') {
            $monolog->pushHandler(new FallbackGroupHandler([
                $handler,
                new StreamHandler($config['fallback_stream']),
            ]));
        } else {
            $monolog->pushHandler($handler);
        }
        return $monolog;
    }
}
