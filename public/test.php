<?php
require '../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

setcookie("name", "Fernando", time() + 2 * 24 * 60 * 60);

echo $_COOKIE['name'];

echo '<br />';

var_dump($_ENV);

echo __DIR__;
