<?php
// Print latest 5 posts from the blogg database using PDO
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=blogg;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT id, title, body, created_at FROM posts ORDER BY id DESC LIMIT 5");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        echo "No rows found\n";
        exit(0);
    }
    foreach ($rows as $r) {
        echo $r['id'] . "\t" . $r['title'] . "\t" . substr($r['body'],0,60) . "\t" . $r['created_at'] . "\n";
    }
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
    exit(1);
}
