<?php
require_once __DIR__ . '/Database.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status      = $_POST['status'] ?? 'todo';
    $priority    = $_POST['priority'] ?? 'medium';

    $validStatuses  = ['todo', 'in_progress', 'done'];
    $validPriorities = ['low', 'medium', 'high'];

    if (empty($title)) {
        $error = "Le titre est obligatoire.";
    } elseif (!in_array($status, $validStatuses)) {
        $error = "Statut invalide.";
    } elseif (!in_array($priority, $validPriorities)) {
        $error = "Priorité invalide.";
    } else {
        try {
            $db = Database::getInstance();
            $db->createTask($title, $description, $status, $priority);
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $error = "Erreur lors de la création : " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nouvelle tâche — DevOps Tasks</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">

    <header>
      <div class="badge">➕ Nouvelle tâche</div>
      <h1>Créer une tâche</h1>
    </header>

    <?php if ($error): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="form-card">
      <h2>Nouvelle tâche</h2>
      <form method="POST" action="create.php">

        <div class="form-group">
          <label for="title">Titre *</label>
          <input type="text" id="title" name="title"
                 value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                 placeholder="Ex: Configurer le pipeline CI/CD" required>
        </div>

        <div class="form-group">
          <label for="description">Description</label>
          <textarea id="description" name="description"
                    placeholder="Décrivez la tâche en détail..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="status">Statut</label>
            <select id="status" name="status">
              <option value="todo" <?= ($_POST['status'] ?? '') === 'todo' ? 'selected' : '' ?>>À faire</option>
              <option value="in_progress" <?= ($_POST['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>En cours</option>
              <option value="done" <?= ($_POST['status'] ?? '') === 'done' ? 'selected' : '' ?>>Terminé</option>
            </select>
          </div>

          <div class="form-group">
            <label for="priority">Priorité</label>
            <select id="priority" name="priority">
              <option value="low" <?= ($_POST['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Faible</option>
              <option value="medium" <?= ($_POST['priority'] ?? 'medium') === 'medium' ? 'selected' : '' ?>>Moyenne</option>
              <option value="high" <?= ($_POST['priority'] ?? '') === 'high' ? 'selected' : '' ?>>Haute</option>
            </select>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">✅ Créer la tâche</button>
          <a href="index.php" class="btn btn-secondary">← Annuler</a>
        </div>

      </form>
    </div>

    <footer>
      Déployé par <span>Abdoul Salam DIALLO</span> · DevOps S4 · D-CLIC / OIF 2027
    </footer>

  </div>
</body>
</html>
