<?php

require_once('mydatabase.php');
$films = getFilmek();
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
    <?php
    if(isset($_POST["sawFilmButton"]))
    {
        
        $userId = $_SESSION['id'];
        if(isset($_POST["sawFilm"]))
        {
            echo "User: ".$userId;
            echo "Film: ".$_POST["filmId"]; 
            saveSawFilm($_POST["filmId"], $userId, 1) ;
            
        }
        else
        {
            saveSawFilm($_POST["filmId"], $userId, 0) ;
            
        }
    }
    ?>
    <div class="container">
        <div class="row">
            <?php foreach($films as $film): ?>
            <div class="col-md-4">
                <div class="card">
                    <img src="<?= $film[4]; ?>" alt="Borítókép" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title"><?= $film[1]; ?></h5>
                        <p class="card-text">Hossz: <?= $film[2]; ?> perc</p>
                        <p class="card-text">Kategória: <?= $film[3]; ?></p>
                    </div>
                    <?php if($_SESSION['permission'] == "admin"): ?>
                    <div class="card-footer">
                        <form action="deleteFilm.php" method="POST" style="display: inline;">
                            <input type="hidden" name="filmId" value="<?= $film[0]; ?>" />
                            <button type="submit" class="btn btn-danger">Törlés</button>
                        </form>
                        <a href="editFilm_form.php?filmId=<?= $film[0]; ?>" class="btn btn-primary">Szerkesztés</a>
                    </div>
                    <?php endif; ?>
                    <div class="card-footer">
                    <form action="" method="POST" style="display: inline;">
                            <input type="hidden" name="filmId" value="<?= $film[0]; ?>" />
                            <label for="checkbox<?= $film[0]; ?>">Láttad már?</label>
                            <input type="checkbox" id="checkbox<?= $film[0]; ?>" name="sawFilm" value="1">
                            <button type="submit" name="sawFilmButton" class="btn btn-success">Mentés</button>
                        </form>
                        
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>