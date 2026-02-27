<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: events.php');
    exit;
}

include 'db.php';

$id = intval($_POST['id'] ?? 0);
if ($id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM events WHERE id = ?');
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log('DB error deleting event: ' . $e->getMessage());
    }
}

header('Location: events.php?deleted=1');
exit;
