<?php
// SQLite keeps setup simple. Swap the DSN for MySQL if you prefer.
function db(): PDO {
    $pdo = new PDO('sqlite:' . __DIR__ . '/ghostnet.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
    return $pdo;
}
