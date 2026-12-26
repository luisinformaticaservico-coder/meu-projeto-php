<?php
$appName = getenv('APP_NAME') ?: ($_ENV['APP_NAME'] ?? 'Página PHP na Nuvem');
$safeAppName = htmlspecialchars($appName, ENT_QUOTES, 'UTF-8');
$now = date('d/m/Y H:i:s');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title><?= $safeAppName ?></title>
</head>
<body>
  <h1><?= $safeAppName ?></h1>
  <p>Aplicação funcionando em: <?= htmlspecialchars($now, ENT_QUOTES, 'UTF-8') ?></p>
</body>
</html>
