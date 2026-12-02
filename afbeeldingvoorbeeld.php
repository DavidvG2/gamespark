<?php
require_once __DIR__ . '/config/conn.php';

$games = $conn->query("SELECT gameName, data FROM game")->fetchAll();

foreach ($games as $game) {
    echo '<h2>' . $game['gameName'] . '</h2>';
    echo '<img src="data:image/png;base64,' . base64_encode($game['data']) . '">';
}
