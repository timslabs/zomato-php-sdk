<?php

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

use Tims\Zomato\ZomatoClient;

/**
 * Smoke example against the live API.
 *
 * export ZOMATO_USER_KEY=your_key
 * php examples/categories.php
 */
$userKey = getenv('ZOMATO_USER_KEY') ?: '';

if ($userKey === '') {
    fwrite(STDERR, "Set ZOMATO_USER_KEY\n");
    exit(1);
}

$client = new ZomatoClient($userKey);
$result = $client->categories();

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL;
