<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Document</title>
</head>
<body>
<nav class="navigacio">
    <?php if(!isset($_SESSION['id']) || empty($_SESSION['id'])): ?>
        <a href="index.php?page=1" hidden>Bejelentkezés</a>
        <a href="index.php?page=2" hidden>Regisztráció</a>
    <?php else: ?>
        <a href="index.php?page=99">Kezdőlap</a>
        <a href="index.php?page=3">Filmek listája</a>
        <a href="index.php?page=8">Sorozatok listája</a>
        <a href="index.php?page=10">Listáim</a>

        <?php if($_SESSION['permission'] == "admin"): ?>
            <a href="index.php?page=4">Film hozzáadása</a>
            <a href="index.php?page=9">Sorozatok hozzáadása</a>
            <a href="index.php?page=5">Kategória hozzáadása</a>
            <a href="index.php?page=7">Keresés</a>
            <a href="index.php?page=6">Profil</a>
        <?php else: ?>
            <a href="index.php?page=7">Keresés</a>
            <a href="index.php?page=6">Profil</a>
        <?php endif; ?>

        <a href="index.php?page=100">Kijelentkezés</a>
    <?php endif; ?>
</nav>

<div class="main">

</div>
</body>
</html>
