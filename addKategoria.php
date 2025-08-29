<?php
    if(isset($_POST['name']) && !empty($_POST['name'])) {
        require_once('mydatabase.php');
        addKategoria($_POST['name']);
        header("Location: index.php?page=4");
    }
    else {
        header("Location: index.php?page=5");
    }
?>
