<?php
    require_once('mydatabase.php');
    $sorozatok = getKategoria();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <form class="shadow w-450 p-3" action="addSorozat.php" method="POST">
            <h4 class="display-4  fs-1">Új sorozat hozzáadása</h4><br>

            <div class="mb-3">
                <label class="form-label">Sorozat neve</label>
                <input type="text" class="form-control" name="cim">
            </div>

            <div class="mb-3">
                <label class="form-label">Hanyadik évad?</label>
                <input type="number" class="form-control" name="evad">
            </div>

            <div class="mb-3">
                <label class="form-label">Hány epizód?</label>
                <input type="number" class="form-control" name="episode">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategóriák</label>
                <select class="form-select" name="kategoria">
                    <?php foreach($sorozatok as $sorozat): ?>
                    <option value="<?php echo $sorozat[0] ?>"><?php echo $sorozat[1] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Borító kép URL</label>
                <input type="url" class="form-control" name="borito">
            </div>

            <button type="submit" class="btn btn-primary">Hozzáad</button>
        </form>
    </div>
</body>

</html>