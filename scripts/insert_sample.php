<?php
// Insert a sample post into the blogg database using PDO
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=blogg;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "INSERT INTO posts (title,body,created_at,updated_at) VALUES ('Sample Post from Assistant','This is a sample post created to verify the create flow.', NOW(), NOW())";
    $pdo->exec($sql);

    echo "OK: inserted sample post\n";
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
    exit(1);
}
