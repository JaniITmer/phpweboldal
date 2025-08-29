<?php
error_reporting(0);
ini_set('display_errors', 0);
require_once('mydatabase.php');

if (isset($_GET['sorozatId']) && !empty($_GET['sorozatId'])) {
    $sorozatId = $_GET['sorozatId'];

    $sorozat = getSorozatById($sorozatId);
    if (!$sorozat) {
        die("Nincs ilyen sorozat az adatbázisban!");
    }
} else {
    die("Hiányzó sorozat azonosító!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sorozatId = $_GET['sorozatId'];
    $newCim = $_POST['cim'];
    $newEvad = $_POST['evad'];
    $newEpisode = $_POST['episode'];
    $newKategoria = $_POST['kategoria'];
    print_r($sorozat);
    echo "<br>$sorozatId<br>";
    updateSorozat($sorozatId, $newCim, $newEvad, $newEpisode, $newKategoria);
    print_r($sorozat);
    
    
    header("Location: index.php?page=8");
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
        
        <form action="editSorozat_form.php?sorozatId=<?php echo $sorozat['id']; ?>" method="POST">
            
            <div class="mb-3">
                <label for="cim" class="form-label">Cím:</label>
                <input type="text" name="cim" id="cim" class="form-control" value="<?php echo $sorozat['cim']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="evad" class="form-label">Évad</label>
                <input type="number" name="evad" id="evad" class="form-control" value="<?php echo $sorozat['evad']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="episode" class="form-label">Részek száma:</label>
                <input type="number" name="episode" id="episode" class="form-control" value="<?php echo $sorozat['episode']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="kategoria" class="form-label">Kategória:</label>
                <select name="kategoria" id="kategoria" class="form-control" required>
                    <?php $kategoria = getKategoria(); ?>
                    <?php foreach ($kategoria as $kat) : ?>
                        <option value="<?php echo $kat[0]; ?>" <?php if ($kat[0] == $sorozat['kategoria']) echo 'selected'; ?>>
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