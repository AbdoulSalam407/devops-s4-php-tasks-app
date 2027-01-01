<?php
require_once __DIR__ . '/Database.php';

$error = null;
$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

try {
    $db = Database::getInstance();
    $task = $db->getTaskById($id);

    if (!$task) {
        header('Location: index.php');
        exit;
    }
} catch (Exception $e) {
    $error = "Erreur : " . $e->getMessage();
    $task = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $task) {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status      = $_POST['status'] ?? 'todo';
    $priority    = $_POST['priority'] ?? 'medium';

    $validStatuses   = ['todo', 'in_progress', 'done'];
    $validPriorities = ['low', 'medium', 'high'];

    if (empty($title)) {
        $error = "Le titre est obligatoire.";
    } elseif (!in_array($status, $validStatuses)) {
        $error = "Statut invalide.";
    } elseif (!in_array($priority, $validPriorities)) {
        $error = "Priorité invalide.";
    } else {
        try {
            $db->updateTask($id, $title, $description, $status, $priority);
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $error = "Erreur lors de la mise à jour : " . $e->getMessage();
        }
    }

    $task['title']       = $title;
    $task['description'] = $description;
    $task['status']      = $status;
    $task['priority']    = $priority;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier la tâche — DevOps Tasks</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">

    <header>
      <div class="badge">✏️ Modifier la tâche #<?= $id ?></div>
      <h1>Modifier la tâche</h1>
    </header>

    <?php if ($error): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($task): ?>
    <div class="form-card">
      <h2>Modifier la tâche #<?= $id ?></h2>
      <form method="POST" action="edit.php?id=<?= $id ?>">

        <div class="form-group">
          <label for="title">Titre *</label>
          <input type="text" id="title" name="title"
                 value="<?= htmlspecialchars($task['title']) ?>" required>
        </div>

        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="status">Statut</label>
            <select id="status" name="status">
              <option value="todo" <?= $task['status'] === 'todo' ? 'selected' : '' ?>>À faire</option>
              <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>>En cours</option>
              <option value="done" <?= $task['status'] === 'done' ? 'selected' : '' ?>>Terminé</option>
            </select>
          </div>

          <div class="form-group">
            <label for="priority">Priorité</label>
            <select id="priority" name="priority">
              <option value="low" <?= $task['priority'] === 'low' ? 'selected' : '' ?>>Faible</option>
              <option value="medium" <?= $task['priority'] === 'medium' ? 'selected' : '' ?>>Moyenne</option>
              <option value="high" <?= $task['priority'] === 'high' ? 'selected' : '' ?>>Haute</option>
            </select>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-success">💾 Enregistrer</button>
          <a href="index.php" class="btn btn-secondary">← Annuler</a>
        </div>

      </form>
    </div>
    <?php endif; ?>

    <footer>
      Déployé par <span>Abdoul Salam DIALLO</span> · DevOps S4 · D-CLIC / OIF 2027
    </footer>

  </div>
</body>
</html>
