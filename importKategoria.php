<?php
    if(isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
        require_once('mydatabase.php');
        importKategoriaFromCSV($_FILES['csv_file']['tmp_name']);
        header("Location: index.php?page=4");
    }
    else {
        header("Location: index.php?page=5");
    }
?>
