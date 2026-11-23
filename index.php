<?php

require 'vendor/autoload.php';

use Carbon\Carbon;

echo "<h1>Hello From Docker!</h1>";
echo "<p>PHP Version : " . PHP_VERSION . "</p>";

$date = Carbon::now()->subMinutes(5);
echo "<p>Last book entry :". $date->diffForHumans() ."</p>";