<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Séminaire</title>
    <link rel="stylesheet" href="/SITE_SEMINAIRE_API_ETUDIANT/css/style.css">
</head>
<body>
  <?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>
<nav>
  
  <a href="index.php?c=conference&a=list">Voir les conférences</a>
<?php if (!empty($_SESSION['user'])): ?>

      <a href="index.php?c=auth&a=logout">Se déconnecter</a>
      <a href="index.php?c=inscription&a=inscriptions">Voir inscriptions</a>
      
  <?php else: ?> 
      <a href="index.php?c=auth&a=login">Se connecter</a>
      <a href="index.php?c=auth&a=register">S'enregistrer</a>
  <?php endif; ?>

</nav>
</nav>
<div>
    <?php
      $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
      $method = $trace[1]["function"];
      $controller = strtolower(str_replace("Controller","",get_class($this)));
      $viewFile = __DIR__ . "/" . $controller . "/" . $method . ".php";
      if (file_exists($viewFile)) include $viewFile;
    ?>
</div>
</body>
</html>