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
            <div class="gametoevoegbuttons">
                <button><a href="gametoevoegen.php">Game Toevoegen</a></button>
                <input type="search" id="searchBox" placeholder="Zoek op naam of releasejaar...">

            </div>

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
                <tbody id="gameList">
                    <?php foreach ($games as $game): ?>
                        <tr data-naam="<?= htmlspecialchars(mb_strtolower($game['gameName']), ENT_QUOTES, 'UTF-8') ?>"
                            data-jaar="<?= htmlspecialchars($game['releasejaar'], ENT_QUOTES, 'UTF-8') ?>">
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
                                    <button class="buttonInBewerken">
                                        <a href="edit.php?id=<?= $game['id'] ?>">Aanpassen</a>
                                    </button>
                                    <form action="app/http/DataController.php" method="post"
                                        onsubmit="return confirm('Weet je zeker dat je deze  <?= $game['gameName'] ?>  <?= $game['releasejaar'] ?> wilt verwijderen?');">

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
            <p id="geenResultaten" style="display: none;">Geen games gevonden.</p>
        </div>
    </main>

    <script>
       
        document.getElementById('searchBox').addEventListener('input', function () {
            const filter = this.value.trim().toLowerCase();
            let zichtbaar = 0;

            document.querySelectorAll('#gameList tr').forEach(rij => {
                const naamMatch = rij.dataset.naam.includes(filter);
                const jaarMatch = rij.dataset.jaar === filter;
                const toon = filter === '' || naamMatch || jaarMatch;

                rij.style.display = toon ? '' : 'none';
                if (toon) zichtbaar++;
            });

            document.getElementById('geenResultaten').style.display = zichtbaar === 0 ? '' : 'none';
        });
    </script>


</html>

<?php
require_once('footer.php');
?>