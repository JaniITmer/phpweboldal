<?php
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    require_once('mydatabase.php');
    login($username,$password);
?>