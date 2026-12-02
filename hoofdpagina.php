    <?php
    require_once('header.php');
   require_once('config/conn.php');

    $query = 'SELECT * FROM game ORDER BY id DESC';
    $statement = $conn->prepare($query);
    $statement->execute();
    $meldingen = $statement->fetchAll();
    ?>

    <main>

        <div class="sec1">
            <h2>Games</h2>
            <button><a href="/gametoevoegen.php">Game Toevoegen</a></button>
        </div>

        <div class="sec2">
            <p>Platform</p>
            <p>Genre</p>
            <p>Status</p>
            <p>Beoordeling</p>
        </div>

        <div>
        </div>
    </main>

    <?php
    require_once('footer.php');
    ?>