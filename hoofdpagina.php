<?php
require_once('header.php');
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
                        <th scope="col">note</th>
                        <th scope="col">Bewerken</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><?= htmlspecialchars($game['gameName'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if (!empty($game['data'])): ?>
                                    <img class="game-afbeelding"
                                        src="data:<?= htmlspecialchars(getAfbeeldingMimeType($game['data']), ENT_QUOTES, 'UTF-8') ?>;base64,<?= base64_encode($game['data']) ?>"
                                        alt="<?= htmlspecialchars($game['gameName'], ENT_QUOTES, 'UTF-8') ?>">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($game['platform'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['genre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['releasejaar'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['status'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['beoordeling'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($game['notitie'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="Bewerken">
                                    <button>bekijken</button>
                                    <button>Bewerken</button>
                                    <form action="app/http/DataController.php" method="post"
                                        onsubmit="return confirm('Weet je zeker dat je deze game wilt verwijderen?');">
                                        <input type="hidden" name="actie" value="delete">
                                        <input type="hidden" name="id" value="<?= $game['id'] ?>">
                                        <button class="buttonInBewerken" type="submit">delete</button>
                                    </form>
                                </div>


                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script>
        document.querySelectorAll('.deleteKnop').forEach(knop => {
            knop.addEventListener('click', () => {
                const id = knop.dataset.id;   // the game's id from data-id

                if (confirm('Weet je zeker dat je deze game wilt verwijderen?')) {

                }
            });
        });
    </script>

</html>

<?php
require_once('footer.php');
?>