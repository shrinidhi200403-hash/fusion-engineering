<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method not allowed.");
}

if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )
) {
    http_response_code(403);
    exit("Invalid request.");
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    exit("Invalid product ID.");
}

$stmt = $pdo->prepare(
    "DELETE FROM products WHERE id = ?"
);

$stmt->execute([$id]);

header("Location: products.php?deleted=1");
exit;