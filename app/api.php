<?php
require_once __DIR__ . '/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$id     = (int) ($_GET['id'] ?? 0);

function jsonResponse(mixed $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = Database::getInstance();

    // GET /api.php — liste toutes les tâches
    if ($method === 'GET' && $id === 0) {
        $tasks = $db->getAllTasks();
        $stats = $db->getStats();
        jsonResponse([
            'success' => true,
            'count'   => count($tasks),
            'stats'   => $stats,
            'tasks'   => $tasks,
        ]);
    }

    // GET /api.php?id=X — une tâche
    if ($method === 'GET' && $id > 0) {
        $task = $db->getTaskById($id);
        if (!$task) {
            jsonResponse(['success' => false, 'message' => 'Tâche introuvable'], 404);
        }
        jsonResponse(['success' => true, 'task' => $task]);
    }

    // POST /api.php — créer une tâche
    if ($method === 'POST') {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $title       = trim($body['title'] ?? '');
        $description = trim($body['description'] ?? '');
        $status      = $body['status'] ?? 'todo';
        $priority    = $body['priority'] ?? 'medium';

        if (empty($title)) {
            jsonResponse(['success' => false, 'message' => 'Le titre est obligatoire'], 400);
        }

        $newId = $db->createTask($title, $description, $status, $priority);
        $task  = $db->getTaskById($newId);
        jsonResponse(['success' => true, 'message' => 'Tâche créée', 'task' => $task], 201);
    }

    // PUT /api.php?id=X — modifier une tâche
    if ($method === 'PUT' && $id > 0) {
        $task = $db->getTaskById($id);
        if (!$task) {
            jsonResponse(['success' => false, 'message' => 'Tâche introuvable'], 404);
        }

        $body        = json_decode(file_get_contents('php://input'), true) ?? [];
        $title       = trim($body['title'] ?? $task['title']);
        $description = trim($body['description'] ?? $task['description']);
        $status      = $body['status'] ?? $task['status'];
        $priority    = $body['priority'] ?? $task['priority'];

        $db->updateTask($id, $title, $description, $status, $priority);
        $updated = $db->getTaskById($id);
        jsonResponse(['success' => true, 'message' => 'Tâche mise à jour', 'task' => $updated]);
    }

    // DELETE /api.php?id=X — supprimer une tâche
    if ($method === 'DELETE' && $id > 0) {
        $task = $db->getTaskById($id);
        if (!$task) {
            jsonResponse(['success' => false, 'message' => 'Tâche introuvable'], 404);
        }
        $db->deleteTask($id);
        jsonResponse(['success' => true, 'message' => 'Tâche supprimée']);
    }

    jsonResponse(['success' => false, 'message' => 'Méthode non supportée'], 405);

} catch (Exception $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Erreur serveur : ' . $e->getMessage(),
    ], 500);
}
