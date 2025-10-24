<?php
$db = 'C:\wamp64\www\YouTicket\youTicket.db';
$dsn = "sqlite:$db";

try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo "Hatalı istek (id eksik)";
        exit;
    }

    $id = (int) $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM Bus_Company WHERE id = :id");
    $stmt->execute([':id' => $id]);

    echo "success";
} catch (PDOException $e) {
    http_response_code(500);
    echo "Veritabanı hatası: " . htmlspecialchars($e->getMessage());
}
