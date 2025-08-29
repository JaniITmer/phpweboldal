<?php
error_reporting(0);
ini_set('display_errors', 0);
require_once('mydatabase.php');
$films = getSeenFilms(); 
$totalTime = 0;

foreach ($films as $film) {
    $totalTime += $film['hossz'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <style>
    .card {
        width: 300px;
    }

    .card-img-top {
        max-width: 100%;
        height: 300px;
    }
    </style>
    <title>Filmek amiket láttam</title>
</head>

<body>
    <h1>Filmek amiket láttam</h1>
    <p class="card-text fw-bold">Az összes filmnézéssel töltött idő: <?= $totalTime; ?> perc</p>
    <?php
if (isset($_POST["sawFilmButton"])) {
    $userId = $_SESSION['id'];
    if (isset($_POST["sawFilm"])) {
        echo "User: " . $userId;
        echo "Film: " . $_POST["filmId"]; 
        saveSawFilm($_POST["filmId"], $userId, 1);
    } else {
        saveSawFilm($_POST["filmId"], $userId, 0);
    }
}
?>

    <div class="container">
        <div class="row">
            <?php foreach ($films as $film): ?>
            <div class="col-md-4">
                <div class="card">
                    <img src="<?= $film['borito']; ?>" alt="Cover Image" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title"><?= $film['cim']; ?></h5>
                        <p class="card-text">Hossz: <?= $film['hossz']; ?> perc</p>
                        <p class="card-text">Kategória: <?= $film['kategoria']; ?></p>
                    </div>
                    <div class="card-footer">
                        <form action="deleteSawFilm.php" method="POST" style="display: inline;">
                            <input type="hidden" name="filmId" value="<?= $film[0]; ?>" />
                            <label for="checkbox<?= $film[0]; ?>">Mégsem Láttad?</label>
                            <button type="submit" name="deleteSawFilm" class="btn btn-danger">Törlés</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div><br>

    

    <a href="download.php" class="btn btn-primary">Letöltés PDF-ben</a>
</body>

</html>