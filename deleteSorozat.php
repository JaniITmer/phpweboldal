<?php
require_once('mydatabase.php');

if(isset($_POST['sorozatId'])) {
    $sorozatId = $_POST['sorozatId'];
    deleteSorozat($sorozatId);
}
?>