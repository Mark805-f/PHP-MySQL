<?php


try {
    $pdo = new PDO("mysql:host=localhost;dbname=testdb", "root", "");

    $sql = "drop table categories";
    $pdo->exec($sql);
    echo "drpo table";
} catch (Exeption $e) {
    echo $e->get_Message();
};
?>