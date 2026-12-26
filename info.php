<?php
// Liste choisie à la main : pas de phpinfo(), qui exposerait la configuration
// du serveur et toutes les variables d'environnement.
$infos = [
    "Application"                  => "tp-docker-php",
    "Version déclarée au lancement" => getenv("APP_VERSION") ?: "non définie",
    "Version inscrite dans l'image" => getenv("IMAGE_VERSION") ?: "non définie",
    "Version PHP"                  => PHP_VERSION,
    "Système du conteneur"         => PHP_OS_FAMILY,
    "Fuseau horaire"               => date_default_timezone_get(),
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Informations - TP Docker PHP</title>
  <style>body{font-family:Arial;margin:3rem;line-height:1.5} table{border-collapse:collapse} th,td{border:1px solid #ccc;padding:.5rem 1rem;text-align:left} th{background:#eee}</style>
</head>
<body>
  <h1>Informations sur l'application</h1>
  <table>
<?php foreach ($infos as $nom => $valeur): ?>
    <tr><th><?= htmlspecialchars($nom) ?></th><td><?= htmlspecialchars($valeur) ?></td></tr>
<?php endforeach; ?>
  </table>
  <p><a href="index.php">Retour à l'accueil</a></p>
</body>
</html>
