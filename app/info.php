<?php
$version  = getenv('APP_VERSION') ?: '1.0.0';
$hostname = gethostname();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Infos système — DevOps Tasks</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">

    <header>
      <div class="badge">ℹ️ Informations système</div>
      <h1>Détails du déploiement</h1>
    </header>

    <div class="nav" style="margin-bottom:20px">
      <a href="index.php" class="btn btn-secondary">← Retour</a>
    </div>

    <!-- APPLICATION -->
    <div class="tasks-table" style="margin-bottom:20px">
      <table>
        <thead><tr><th colspan="2">📦 Application</th></tr></thead>
        <tbody>
          <tr><td>Version</td><td><strong><?= htmlspecialchars($version) ?></strong></td></tr>
          <tr><td>Conteneur / Hostname</td><td><?= htmlspecialchars($hostname) ?></td></tr>
          <tr><td>Date serveur</td><td><?= date('Y-m-d H:i:s') ?></td></tr>
        </tbody>
      </table>
    </div>

    <!-- ENVIRONNEMENT -->
    <div class="tasks-table" style="margin-bottom:20px">
      <table>
        <thead><tr><th colspan="2">🛠️ Environnement</th></tr></thead>
        <tbody>
          <tr><td>PHP</td><td><?= phpversion() ?></td></tr>
          <tr><td>Serveur web</td><td><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') ?></td></tr>
          <tr><td>Système</td><td><?= PHP_OS ?></td></tr>
          <tr><td>Architecture</td><td><?= PHP_INT_SIZE === 8 ? '64-bit' : '32-bit' ?></td></tr>
        </tbody>
      </table>
    </div>

    <!-- DÉPLOIEMENT -->
    <div class="tasks-table" style="margin-bottom:20px">
      <table>
        <thead><tr><th colspan="2">🚀 Déploiement</th></tr></thead>
        <tbody>
          <tr><td>Orchestration</td><td>Kubernetes (Minikube)</td></tr>
          <tr><td>Package manager</td><td>Helm</td></tr>
          <tr><td>IaC Provisioning</td><td>Terraform</td></tr>
          <tr><td>IaC Configuration</td><td>Ansible</td></tr>
          <tr><td>Cloud</td><td>Fly.io</td></tr>
          <tr><td>CI/CD</td><td>GitHub Actions</td></tr>
          <tr><td>Registry</td><td>Docker Hub</td></tr>
        </tbody>
      </table>
    </div>

    <!-- LIENS -->
    <div class="nav">
      <a href="health.php" class="btn btn-primary">❤️ Health Check</a>
      <a href="api.php" class="btn btn-secondary">🔌 API REST</a>
      <a href="index.php" class="btn btn-secondary">← Retour</a>
    </div>

    <footer>
      Déployé par <span>Abdoul Salam DIALLO</span> · DevOps S4 · D-CLIC / OIF 2027
    </footer>

  </div>
</body>
</html>
