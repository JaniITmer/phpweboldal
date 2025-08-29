<?php
require_once('mydatabase.php');

if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $searchType = $_GET['searchType'];

    $films = array();

    switch ($searchType) {
        case 'title':
            $films = searchFilmByTitle($searchTerm);
            break;
        case 'category':
            $films = searchFilmByCategory($searchTerm);
            break;
        case 'length':
            $films = searchFilmByLength($searchTerm);
            break;
    }

    if (count($films) > 0) {
        foreach ($films as $film) {
            echo '<div class="col-md-4">';
            echo '<div class="card">';
            echo '<img src="' . $film[4] . '" alt="Borítókép" class="card-img-top">';
            echo '<div class="card-body">';
            echo '<h5 class="card-title">' . $film[1] . '</h5>';
            echo '<p class="card-text">Hossz: ' . $film[2] . ' perc</p>';
            echo '<p class="card-text">Kategória: ' . $film[3] . '</p>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<div class="alert alert-danger" role="alert">Nincs találat.</div>';
    }
}
?>
