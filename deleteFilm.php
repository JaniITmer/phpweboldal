<?php
require_once('mydatabase.php');

if(isset($_POST['filmId'])) {
    $filmId = $_POST['filmId'];
    deleteFilm($filmId);
}
?>

