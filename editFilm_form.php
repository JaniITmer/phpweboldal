<?php
error_reporting(0);
ini_set('display_errors', 0);
require_once('mydatabase.php');

if (isset($_GET['filmId']) && !empty($_GET['filmId'])) {
    $filmId = $_GET['filmId'];
    $film = getFilmById($filmId);
    if (!$film) {
        die("Nincs ilyen film az adatbázisban!");
    }
} else {
    die("Hiányzó film azonosító!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newCim = $_POST['cim'];
    $newHossz = $_POST['hossz'];
    $newKategoria = $_POST['kategoria'];

    updateFilm($filmId, $newCim, $newHossz, $newKategoria);
    header("Location: index.php?page=3");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>Szerkesztés</title>
</head>

<body>
    <div class="container">
        <h1 class="display-4">Szerkesztés</h1>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="cim" class="form-label">Cím:</label>
                <input type="text" name="cim" id="cim" class="form-control" value="<?php echo $film['cim']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="hossz" class="form-label">Hossz:</label>
                <input type="number" name="hossz" id="hossz" class="form-control" value="<?php echo $film['hossz']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="kategoria" class="form-label">Kategória:</label>
                <select name="kategoria" id="kategoria" class="form-control" required>
                    <?php $kategoria = getKategoria(); ?>
                    <?php foreach ($kategoria as $kat) : ?>
                        <option value="<?php echo $kat[0]; ?>" <?php if ($kat[0] == $film['kategoria']) echo 'selected'; ?>>
                            <?php echo $kat[1]; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Mentés</button>
        </form>
    </div>

</body>

</html>
