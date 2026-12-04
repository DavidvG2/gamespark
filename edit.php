<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('Ongeldig id.');
}
require_once 'config/conn.php';
$query = 'SELECT * FROM game WHERE id = :id';
$statement = $conn->prepare($query);
$statement->execute([':id' => $id]);
$game = $statement->fetch();

if (!$game) {
    http_response_code(404);
    exit('Melding niet gevonden.');
}

// korte helper om tekst veilig te tonen
function e($waarde)
{
    return htmlspecialchars((string) $waarde, ENT_QUOTES, 'UTF-8');
}

// keuzes voor de dropdowns (waarde => tekst)
$platforms = ['None' => 'none', 'PC' => 'PC', 'PlayStation' => 'PlayStation', 'Xbox' => 'Xbox', 'NintendoSwitch' => 'Nintendo Switch', 'Mobiel' => 'Mobiel'];
$genres = ['Actie', 'Avontuur', 'RPG', 'Shooter', 'Platformer', 'Simulatie', 'Strategie', 'Sport', 'Race', 'Puzzel'];
$statussen = ['Wishlist', 'In bezit', 'Speelt nu', 'Uitgespeeld'];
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
    <?php
    require_once('header.php');
    ?>

    <main>

        <div class="gameToevoegen">
            <div class="ToevoegFormHeader">
                <a href="index.php" class="NaarIndexPaginaKnopBoven"> ←Terug naar Games </a>
                <h1>Edit</h1>
            </div>

            <form action="app/http/DataController.php" class="toevoegForm" method="post" enctype="multipart/form-data">
                <input type="hidden" name="actie" value="update">
                <input type="hidden" name="id" value="<?= (int) $game['id'] ?>">

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="naam">Naam game * </label>
                        <p><?= e($game['gameName']) ?></p>
                    </div>
                    <input class="InputGameToevoegen" type="text" id="naam" name="naam"
                        value="<?= e($game['gameName']) ?>" required>
                </div>

                <div class="Form-Group">
                    <label class="LabelGameToevoegen" for="afbeelding">Afbeelding (leeg = oude houden)</label>
                    <input class="InputGameToevoegen" type="file" id="afbeelding" name="afbeelding" accept="image/*">
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="platform">Platform * </label>
                        <p><?= e($game['platform']) ?></p>
                    </div>
                    <select class="InputGameToevoegen" id="platform" name="platform" required>
                        <?php foreach ($platforms as $waarde => $tekst): ?>
                            <option value="<?= e($waarde) ?>" <?= $game['platform'] === $waarde ? 'selected' : '' ?>>
                                <?= e($tekst) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="genre">Genre *</label>
                        <p><?= e($game['genre']) ?></p>
                    </div>
                    <select class="InputGameToevoegen" id="genre" name="genre" required>
                        <?php foreach ($genres as $genre): ?>
                            <option value="<?= e($genre) ?>" <?= $game['genre'] === $genre ? 'selected' : '' ?>>
                                <?= e($genre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="releasejaar">Releasejaar *</label>
                        <p><?= e($game['releasejaar']) ?></p>
                    </div>
                    <input class="InputGameToevoegen" type="number" id="releasejaar" name="releasejaar" min="1950"
                        max="2100" value="<?= e($game['releasejaar']) ?>" required>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="status">Status *</label>
                        <p><?= e($game['status']) ?></p>
                    </div>
                    <select class="InputGameToevoegen" id="status" name="status" required>
                        <?php foreach ($statussen as $status): ?>
                            <option value="<?= e($status) ?>" <?= $game['status'] === $status ? 'selected' : '' ?>>
                                <?= e($status) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="beoordeling">Beoordeling (1-10) *</label>
                        <p><?= e($game['beoordeling']) ?></p>
                    </div>
                    <input class="InputGameToevoegen" type="number" id="beoordeling" name="beoordeling" min="1" max="10"
                        value="<?= e($game['beoordeling']) ?>" required>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="note">Note *</label>
                        <p><?= e($game['notitie']) ?></p>
                    </div>
                    <input class="InputGameToevoegen" type="text" id="note" name="note"
                        value="<?= e($game['notitie']) ?>" required>
                </div>
                <hr>

                <div class="Form-Knoppen">
                    <button type="submit" class="opslaanKnop">Opslaan</button>
                    <a href="index.php" class="NaarIndexPaginaKnop">Annuleren</a>
                </div>
            </form>
            <div class="line"></div>
        </div>

    </main>

    <?php
    require_once('footer.php');
    ?>

</body>


</html>
