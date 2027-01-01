<?php
require_once __DIR__ . '/Database.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    $db = Database::getInstance();
    $task = $db->getTaskById($id);

    if ($task) {
        $db->deleteTask($id);
    }
} catch (Exception $e) {
    // Silently fail and redirect
}

header('Location: index.php');
exit;
