<?php

/*
  PhriX, A Lightweight PHP Micro Framework
  (c) 2025 Reajul Hasan Raju — https://rhraju.com
  MIT Licensed
*/

require_once __DIR__ . '/../vendor/autoload.php';

use Core\Kernel;
use Core\Logger;
use Core\Request;
use Core\Response;

$app = new Kernel();
$request = new Request();

try {
    $app->run($request, new Response());
} catch (Throwable $e) {
    Logger::error($e->getMessage() . "\n" . $e->getTraceAsString());
    http_response_code(500);
    if (getenv('APP_DEBUG') === 'true') {
        echo "<pre>Uncaught Exception: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "\n" . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, 'UTF-8') . "</pre>";
    } else {
        echo 'Internal Server Error';
    }
}
