<?php
require_once __DIR__ . '/Database.php';

$error = null;
$success = null;

try {
    $db = Database::getInstance();
    $tasks = $db->getAllTasks();
    $stats = $db->getStats();
} catch (Exception $e) {
    $error = "Connexion à la base de données impossible : " . $e->getMessage();
    $tasks = [];
    $stats = ['total' => 0, 'todo' => 0, 'in_progress' => 0, 'done' => 0, 'high_priority' => 0];
}

$version = getenv('APP_VERSION') ?: '1.0.0';

$statusLabels = ['todo' => 'À faire', 'in_progress' => 'En cours', 'done' => 'Terminé'];
$priorityLabels = ['low' => 'Faible', 'medium' => 'Moyenne', 'high' => 'Haute'];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestionnaire de Tâches DevOps</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">

    <header>
      <div class="badge">🚀 DevOps Tasks Manager — v<?= htmlspecialchars($version) ?></div>
      <h1>Gestionnaire de Tâches</h1>
      <p class="subtitle">Kubernetes · Helm · Terraform · Ansible · Fly.io</p>
    </header>

    <?php if ($error): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- STATS -->
    <div class="stats">
      <div class="stat-card">
        <div class="stat-number"><?= $stats['total'] ?></div>
        <div class="stat-label">Total</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $stats['todo'] ?></div>
        <div class="stat-label">À faire</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $stats['in_progress'] ?></div>
        <div class="stat-label">En cours</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $stats['done'] ?></div>
        <div class="stat-label">Terminées</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= $stats['high_priority'] ?></div>
        <div class="stat-label">Priorité haute</div>
      </div>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar">
      <div class="nav">
        <a href="index.php" class="btn btn-secondary">📋 Tâches</a>
        <a href="info.php" class="btn btn-secondary">ℹ️ Infos</a>
        <a href="health.php" class="btn btn-secondary">❤️ Santé</a>
        <a href="api.php" class="btn btn-secondary">🔌 API</a>
      </div>
      <a href="create.php" class="btn btn-primary">+ Nouvelle tâche</a>
    </div>

    <!-- TASKS -->
    <div class="tasks-table">
      <?php if (empty($tasks)): ?>
      <div class="empty-state">
        <div class="icon">📝</div>
        <p>Aucune tâche pour l instant.</p>
        <a href="create.php" class="btn btn-primary" style="margin-top:16px">+ Créer la première tâche</a>
      </div>
      <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Statut</th>
            <th>Priorité</th>
            <th>Créée le</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tasks as $task): ?>
          <tr>
            <td><?= $task['id'] ?></td>
            <td><strong><?= htmlspecialchars($task['title']) ?></strong></td>
            <td><?= htmlspecialchars(mb_substr($task['description'] ?? '', 0, 60)) ?><?= strlen($task['description'] ?? '') > 60 ? '...' : '' ?></td>
            <td><span class="badge-status status-<?= $task['status'] ?>"><?= $statusLabels[$task['status']] ?></span></td>
            <td><span class="badge-priority priority-<?= $task['priority'] ?>"><?= $priorityLabels[$task['priority']] ?></span></td>
            <td><?= date('d/m/Y', strtotime($task['created_at'])) ?></td>
            <td>
              <div class="actions">
                <a href="edit.php?id=<?= $task['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                <a href="delete.php?id=<?= $task['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette tâche ?')">🗑️</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

    <footer>
      Déployé par <span>Abdoul Salam DIALLO</span> ·
      DevOps S4 · D-CLIC / OIF 2027 ·
      <span>v<?= htmlspecialchars($version) ?></span>
    </footer>

  </div>
</body>
</html>
