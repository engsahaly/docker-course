<?php

require 'vendor/autoload.php';

use Carbon\Carbon;

echo "<h1>Hello From Docker!</h1>";
echo "<p>PHP Version : " . PHP_VERSION . "</p>";

$date = Carbon::now()->subMinutes(5);
echo "<p>Last book entry :". $date->diffForHumans() ."</p>";

// $count = @file_get_contents('./data/visits.txt') + 1;
// file_put_contents('./data/visits.txt', $count);
$client = new Predis\Client([
    'scheme' => 'tcp',
    'host'   => 'redis',
    'port'   => 6379,
]);
$count = $client->incr('visits');
echo "visits : $count";