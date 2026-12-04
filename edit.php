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
                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="naam">Naam game * </label>
                        <p><?= htmlspecialchars($game['gameName'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                      
                    
                    <input class="InputGameToevoegen" type="text" id="naam" name="naam" required>
                </div>

                <div class="Form-Group">
                    <label class="LabelGameToevoegen" for="afbeelding">Afbeelding *</label>
                    <input class="InputGameToevoegen" type="file" id="afbeelding" name="afbeelding" accept="image/*"
                        value="Upload" required>

                </div>

                <div class="Form-Group">
                     <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="platform">platform * </label>
                        <p><?= htmlspecialchars($game['platform'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <select class="InputGameToevoegen" id="platform" name="platform" required>
                        <option value="None"> none</option>
                        <option value="PC">PC</option>
                        <option value="PlayStation">PlayStation</option>
                        <option value="Xbox">Xbox</option>
                        <option value="NintendoSwitch">Nintendo Switch</option>
                        <option value="Mobiel">Mobiel</option>
                    </select>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="genre">Genre *</label>
                        <p><?= htmlspecialchars($game['genre'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <select class="InputGameToevoegen" id="genre" name="genre" required>
                        <option value="" disabled selected>Selecteer genre</option>
                        <option value="Actie">Actie</option>
                        <option value="Avontuur">Avontuur</option>
                        <option value="RPG">RPG</option>
                        <option value="Shooter">Shooter</option>
                        <option value="Platformer">Platformer</option>
                        <option value="Simulatie">Simulatie</option>
                        <option value="Strategie">Strategie</option>
                        <option value="Sport">Sport</option>
                        <option value="Race">Race</option>
                        <option value="Puzzel">Puzzel</option>
                    </select>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="releasejaar">Releasejaar *</label>
                        <p><?= htmlspecialchars($game['releasejaar'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <input class="InputGameToevoegen" type="number" id="releasejaar" name="releasejaar" min="1950"
                        max="2100" required>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="status">Status *</label>
                        <p><?= htmlspecialchars($game['status'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <select class="InputGameToevoegen" id="status" name="status" required>
                        <option value="" disabled selected>Selecteer status</option>
                        <option value="Wishlist">Wishlist</option>
                        <option value="In bezit">In bezit</option>
                        <option value="Speelt nu">Speelt nu</option>
                        <option value="Uitgespeeld">Uitgespeeld</option>
                    </select>
                </div>

                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="beoordeling">Beoordeling (1-10) *</label>
                        <p><?= htmlspecialchars($game['beoordeling'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <input class="InputGameToevoegen" type="number" id="beoordeling" name="beoordeling" min="1" max="10"
                        required>
                </div>
                <div class="Form-Group">
                    <div class="editForm-group">
                        <label class="LabelGameToevoegen" for="note">Note *</label>
                        <p><?= htmlspecialchars($game['notitie'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <input class="InputGameToevoegen" type="text" id="note" name="note" required>
                </div>
                <hr>

                <div class="Form-Knoppen">
                    <button type="submit" class="opslaanKnop">Opslaan</button>
                    <a href="index.php" class="NaarIndexPaginaKnop">Annuleren</a>
                </div>
                <input type="hidden" name="actie" value="update">
            </form>
            <div class="line"></div>
        </div>

    </main>

    <?php
    require_once('footer.php');
    ?>

</body>


</html>