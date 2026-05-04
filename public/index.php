<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Greeting;

$greeting = new Greeting();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP Practice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($greeting->message(), ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Your PHP practice environment is ready.</p>
</body>
</html>
