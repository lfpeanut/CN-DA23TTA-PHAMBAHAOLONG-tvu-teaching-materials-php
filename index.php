<?php
declare(strict_types=1);

require __DIR__ . '/core/bootstrap.php';

$route = (string)($_GET['r'] ?? 'home/index');
Router::dispatch($route);
