<?php
// Only accept POST to prevent accidental deletion via link prefetching / GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

include 'db.php';

$id = intval($_POST['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM registrations WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log('DB error deleting registration: ' . $e->getMessage());
    }
}

header("Location: index.php?deleted=1");
exit;
