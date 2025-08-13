<?php

/**
 * Quiz Application Entry Point
 *
 * @package  QuizApp
 * @author   Kai Minato <minatodevstar@gmail.com>
 */
require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
  $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
