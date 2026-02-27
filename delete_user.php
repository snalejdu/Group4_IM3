<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: users.php');
    exit;
}

include 'db.php';

$id = intval($_POST['id'] ?? 0);
if ($id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log('DB error deleting user: ' . $e->getMessage());
    }
}

header('Location: users.php?deleted=1');
exit;
