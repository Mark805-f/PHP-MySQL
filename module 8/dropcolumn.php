<?php


try {
    $pdo = new PDO("mysql:host=localhost;dbname=db", "root", "");

    $sql = "ALTER Table users drop username";
    $pdo->exec($sql);
    echo "colunm drop";
} catch (Exeption $e) {
    echo $e->get_Message();
};
?>