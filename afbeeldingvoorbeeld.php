<?php
require_once __DIR__ . '/config/conn.php';

$games = $conn->query("SELECT gameName, data FROM game")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php foreach ($games as $game): ?>
        <?php $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($game['data']); ?>
        <h2><?= htmlspecialchars($game['gameName']) ?></h2>
        <img  class="UploadedImg" src="data:<?= $mime ?>;base64,<?= base64_encode($game['data']) ?>" alt="<?= htmlspecialchars($game['gameName']) ?>">
    <?php endforeach; ?>
</body>
</html>