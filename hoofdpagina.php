    <?php
    require_once('config/conn.php');

    $query = 'SELECT * FROM game ORDER BY id DESC';
    $statement = $conn->prepare($query);
    $statement->execute();
    $games = $statement->fetchAll(PDO::FETCH_ASSOC);

    function getAfbeeldingMimeType($afbeelding)
    {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer($afbeelding);

        return str_starts_with($mimeType, 'image/') ? $mimeType : 'image/jpeg';
    }
    ?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamespark</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require_once('header.php'); ?>

    <main>

        <div class="sec1">
            <h2>Games</h2>
            <button><a href="gametoevoegen.php">Game Toevoegen</a></button>
        </div>

        <div class="sec2">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Naam Game</th>
                        <th scope="col">Afbeelding</th>
                        <th scope="col">Platform</th>
                        <th scope="col">Genre</th>
                        <th scope="col">Releasejaar</th>
                        <th scope="col">Status</th>
                        <th scope="col">Beoordeling</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><?= htmlspecialchars($game['gameName'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if (!empty($game['data'])): ?>
                                    <img
                                        class="game-afbeelding"
                                        src="data:<?= htmlspecialchars(getAfbeeldingMimeType($game['data']), ENT_QUOTES, 'UTF-8') ?>;base64,<?= base64_encode($game['data']) ?>"
                                        alt="<?= htmlspecialchars($game['gameName'], ENT_QUOTES, 'UTF-8') ?>">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($game['platform'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['genre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['releasejaar'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['status'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['beoordeling'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div>
        </div>
    </main>

    <?php
    require_once('footer.php');
    ?>