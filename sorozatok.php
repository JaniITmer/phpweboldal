<?php
    require_once('mydatabase.php');
    $sorozatok = getSorozatok();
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
    <title>Document</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <?php foreach($sorozatok as $sorozat): ?>
            <div class="col-md-4">
                <div class="card">
                    <img src="<?php echo $sorozat[5]; ?>" alt="Borítókép" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $sorozat[1]; ?></h5>
                        <p class="card-text">Évad: <?php echo $sorozat[2];?></p>
                        <p class="card-text">Részek száma: <?php echo $sorozat[3]; ?></p>
                        <p class="card-text">Kategoria:<?php echo $sorozat[4]; ?></p>
                    </div>


                    <?php if($_SESSION['permission'] == "admin"): ?>
                    <div class="card-footer">
                        <form action="deleteSorozat.php" method="POST" style="display: inline;">
                            <input type="hidden" name="sorozatId" value="<?php echo $sorozat[0]; ?>" />
                            <button type="submit" class="btn btn-danger">Törlés</button>
                        </form>
                        <a href="editSorozat_form.php?sorozatId=<?php echo $sorozat[0]; ?>"
                            class="btn btn-primary">Szerkesztés</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>