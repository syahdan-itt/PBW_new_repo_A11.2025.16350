<?php
$host = "mysql";
$port = 3306;
$user = "pbw";
$password = "12345678";
$database = "webdailyjournal";

$connection = mysqli_connect($host, $user, $password, $database, $port);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

return $connection;