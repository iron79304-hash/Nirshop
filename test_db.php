<?php
require_once __DIR__ . '/includes/config.php';
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "DB OK\n";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_NUM);
    if (!$tables) {
        echo "No tables found\n";
    } else {
        echo "Tables:\n";
        foreach ($tables as $t) {
            echo " - " . $t[0] . "\n";
        }
    }
} catch (PDOException $e) {
    echo "DB ERROR: " . $e->getMessage() . "\n";
}
?>