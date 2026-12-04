<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Deze pagina accepteert alleen POST-requests.');
}

require_once __DIR__ . '/../../config/conn.php';
if (($_POST['actie'] ?? '') === 'delete') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id === false) {
        exit('Ongeldig id');
    }

    $statement = $conn->prepare('DELETE FROM game WHERE id = :id');
    $statement->execute([':id' => $id]);

    header('Location: ../../hoofdpagina.php');
    exit('');


} elseif (($_POST['actie'] ?? '') === 'create') {
    $gameName = trim($_POST['naam'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $platform = $_POST['platform'] ?? '';
    $releasejaar = $_POST['releasejaar'] ?? '';
    $status = $_POST['status'] ?? '';
    $beoordeling = $_POST['beoordeling'] ?? '';
    $afbeelding = false;
    $note = $_POST['note'] ?? '';
    $errors = [];
    if (isset($_FILES['afbeelding'])) {
        $afbeelding = $_FILES['afbeelding'];


        if ($afbeelding['error'] == 0) {
            $name = $afbeelding['name'];
            $type = $afbeelding['type'];
            $data = file_get_contents($afbeelding['tmp_name']);

            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($type, $allowed_types)) {
                $afbeelding = $data;
            } else {
                $errors[] = 'Invalid file type. Only JPEG, PNG, and GIF are allowed.';
            }
        } else {
            echo "Upload error occurred.";
            die;
        }
        ;
    } else {
        $errors[] = 'Geen afbeelding geüpload';
    }
    ;
    $validPlatforms = ['None', 'PC', 'PlayStation', 'Xbox', 'NintendoSwitch', 'Mobiel'];
    $validGenres = ['Actie', 'Avontuur', 'RPG', 'Shooter', 'Platformer', 'Simulatie', 'Strategie', 'Sport', 'Race', 'Puzzel'];
    if (!in_array($platform, $validPlatforms)) {
        $errors[] = 'Invalid Platform';
    }
    ;
    if (!in_array($genre, $validGenres)) {
        $errors[] = 'Invalid Genre';
    }
    ;

    // Releasejaar: hele getal tussen 1950 en 2100 (zelfde als min/max in het formulier)
    $releasejaar = filter_var($releasejaar, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1950, 'max_range' => 2100],
    ]);
    if ($releasejaar === false) {
        $errors[] = 'Invalid Releasejaar (1950-2100)';
    }
    ;


    $validStatuses = ['Wishlist', 'In bezit', 'Speelt nu', 'Uitgespeeld'];
    if (!in_array($status, $validStatuses)) {
        $errors[] = 'Invalid Status';
    }
    ;

    // check
    $beoordeling = filter_var($beoordeling, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 10],
    ]);
    if ($beoordeling === false) {
        $errors[] = 'Invalid Beoordeling (1-10)';
    }
    ;

    //no double game check
    $check = $conn->prepare("SELECT COUNT(*) FROM game WHERE gameName = :gameName AND releasejaar = :releasejaar");
    $check->execute([
        ':gameName' => $gameName,
        ':releasejaar' => $releasejaar,
    ]);
    if ($check->fetchColumn() > 0) {
        $errors[] = 'Deze game bestaat al';
    }
    ;


    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo $error . '<br>';
        }
        exit;
    }
    ;



    $query = "INSERT INTO game (gameName, genre ,data,platform,releasejaar,status,beoordeling,notitie )
          VALUES (:gameName, :genre, :data,:platform,:releasejaar,:status,:beoordeling,:notitie)";

    $statement = $conn->prepare($query);
    $statement->execute([
        ':gameName' => $gameName,
        ':genre' => $genre,
        ':data' => $afbeelding,
        ':platform' => $platform,
        ':releasejaar' => $releasejaar,
        ':status' => $status,
        ':beoordeling' => $beoordeling,
        ':notitie' => $note,
    ]);

    header('Location: ../../hoofdpagina.php');
    exit;

} elseif (($_POST['actie'] ?? '') === 'update') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    $gameName = trim($_POST['naam'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $platform = $_POST['platform'] ?? '';
    $releasejaar = $_POST['releasejaar'] ?? '';
    $status = $_POST['status'] ?? '';
    $beoordeling = $_POST['beoordeling'] ?? '';
    $afbeelding = null; // null = oude afbeelding houden
    $note = trim($_POST['note'] ?? '');
    $errors = [];

    if ($id === false) {
        exit('Ongeldig id');
    }

    if ($gameName === '') {
        $errors[] = 'Naam is verplicht';
    }

    // afbeelding is optioneel bij bewerken
    $upload = $_FILES['afbeelding'] ?? null;
    if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($upload['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload error occurred.';
        } elseif (!in_array($upload['type'], ['image/jpeg', 'image/png', 'image/gif'])) {
            $errors[] = 'Invalid file type. Only JPEG, PNG, and GIF are allowed.';
        } else {
            $afbeelding = file_get_contents($upload['tmp_name']);
        }
    }

    $validPlatforms = ['None', 'PC', 'PlayStation', 'Xbox', 'NintendoSwitch', 'Mobiel'];
    $validGenres = ['Actie', 'Avontuur', 'RPG', 'Shooter', 'Platformer', 'Simulatie', 'Strategie', 'Sport', 'Race', 'Puzzel'];
    $validStatuses = ['Wishlist', 'In bezit', 'Speelt nu', 'Uitgespeeld'];

    if (!in_array($platform, $validPlatforms)) {
        $errors[] = 'Invalid Platform';
    }
    if (!in_array($genre, $validGenres)) {
        $errors[] = 'Invalid Genre';
    }
    if (!in_array($status, $validStatuses)) {
        $errors[] = 'Invalid Status';
    }

    $releasejaar = filter_var($releasejaar, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1950, 'max_range' => 2100],
    ]);
    if ($releasejaar === false) {
        $errors[] = 'Invalid Releasejaar (1950-2100)';
    }

    $beoordeling = filter_var($beoordeling, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 10],
    ]);
    if ($beoordeling === false) {
        $errors[] = 'Invalid Beoordeling (1-10)';
    }

    // dubbele game check, maar deze game zelf niet meetellen
    $check = $conn->prepare('SELECT COUNT(*) FROM game WHERE gameName = :gameName AND releasejaar = :releasejaar AND id != :id');
    $check->execute([
        ':gameName' => $gameName,
        ':releasejaar' => $releasejaar,
        ':id' => $id,
    ]);
    if ($check->fetchColumn() > 0) {
        $errors[] = 'Deze game bestaat al';
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo $error . '<br>';
        }
        exit;
    }

    $velden = [
        ':gameName' => $gameName,
        ':genre' => $genre,
        ':platform' => $platform,
        ':releasejaar' => $releasejaar,
        ':status' => $status,
        ':beoordeling' => $beoordeling,
        ':notitie' => $note,
        ':id' => $id,
    ];

    $query = 'UPDATE game
        SET gameName = :gameName,
            genre = :genre,
            platform = :platform,
            releasejaar = :releasejaar,
            status = :status,
            beoordeling = :beoordeling,
            notitie = :notitie';

    // alleen de afbeelding vervangen als er een nieuwe is geüpload
    if ($afbeelding !== null) {
        $query .= ', data = :data';
        $velden[':data'] = $afbeelding;
    }

    $query .= ' WHERE id = :id';

    $statement = $conn->prepare($query);
    $statement->execute($velden);

    header('Location: ../../hoofdpagina.php');
    exit;
}



