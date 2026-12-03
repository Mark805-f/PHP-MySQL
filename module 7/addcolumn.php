<?php

$host = "localhost";
$user = "root";
$pass = "";
try {
    $PDO = new PDO("mysql:host=$host", $user, $pass);

    $sql = "ALTER Table users add city VARCHAR(255)";
    $PDO->exec($sql);
    echo "NEw column created";
} catch (Exeption $e) {
    echo "not created";
};


?>