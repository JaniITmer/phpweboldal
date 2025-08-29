<?php
    if(isset($_GET['page']) && !empty($_GET['page'])) {
        switch($_GET['page']) {
            case 1:
                require_once('login_form.php');
                break;
            case 2:
                require_once('register_form.php');
                break;
            case 3:
                require_once('filmek.php');
                break;
            case 4:
                require_once('addFilm_form.php');
                break;
            case 5:
                require_once('addKategoria_form.php');
                break;
            case 6:
                require_once('profil.php');
                break;
            case 7:
                require_once('search.php');
                break;
            case 8:
                require_once('sorozatok.php');
                break;
            case 9:
                require_once('addsorozat_form.php');
                break;
            case 10:
                require_once('listaim.php');
                break;
            case 99:
                require_once('home.php');
                break;
            case 100:
                require_once('logout.php');
                break;
        }
    }
    else {
        header("Location: index.php?page=1");
    }
?> 