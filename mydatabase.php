<?php
    define('dbHOST', 'localhost');
    define('dbUSERNAME', 'root');
    define('dbPASSWORD', '');
    define('dbDATABASE', 'filmek');
    define('dbPORT', 3306);

    function connect() {
        $connection = mysqli_connect(dbHOST, dbUSERNAME, dbPASSWORD, dbDATABASE, dbPORT);
        if(!$connection) {
            die("Hiba az adatbázis kapcsolat kiépítése során: ".mysqli_connect_error());
        }
        return $connection;
    }

    function add_user($username,$email,$password,$permission,$profil) {
        $connection = connect();
        $query = "INSERT INTO users (username,email,password,permission,profil)
                  VALUES ('$username','$email','$password','$permission','$profil')";
        mysqli_query($connection, $query) or die("Hiba a lekérdezésben: $query");
        mysqli_close($connection);
    }

    function login($username,$password) {
        $connection = connect();
        $query = "SELECT * FROM users WHERE username LIKE '$username' AND password LIKE '$password'";
        $result = mysqli_query($connection, $query) or die("Hiba a lekérdezésben: $query");
        $users = mysqli_fetch_row($result);
        if(!$users) {
            header("Location: login_form.php?page=1&error=Hibás+adatok");
        }
        else {
            session_start();
            $_SESSION['id'] = $users[0];
            $_SESSION['username'] = $users[1];
            $_SESSION['permission'] = $users[4];
            header("Location: index.php?page=99");
        }
    }

    function getFilmek() {
        $connection = connect();
        $query = "SELECT f.id, f.cim, f.hossz, k.name AS kategoria, f.borito
                  FROM fillms f
                  LEFT JOIN kategoria k ON f.kategoria = k.id";
        $result = mysqli_query($connection, $query);
        $films = mysqli_fetch_all($result);
        mysqli_close($connection);
        if (!$films) {
            die("<h2>Nincsen még film az adatbázisban!</h2>");
        }
        
        return $films;
    }
    function getSorozatok() {
        $connection = connect();
        $query = "SELECT s.id,s.cim,s.evad, s.episode, k.name AS kategoria, s.borito
        FROM sorozatok s
        LEFT JOIN kategoria k ON s.kategoria = k.id";
        $result = mysqli_query($connection, $query);
        $sorozatok = mysqli_fetch_all($result);
        mysqli_close($connection);
        if (!$sorozatok) {
            die("<h2>Nincsen még sorozat az adatbázisban!</h2>");
        }
        
        return $sorozatok;
    }
    
    function addFilmek($cim,$hossz,$kategoria,$borito) {
        $connection = connect();
        $query = "INSERT INTO fillms (cim,hossz,kategoria,borito)
                  VALUES ('$cim','$hossz','$kategoria','$borito')";
        mysqli_query($connection, $query);
        header("Location: index.php?page=3");
    }

    function addSorozat($cim,$evad,$episode,$kategoria,$borito) {
        $connection = connect();
        $query = "INSERT INTO sorozatok (cim,evad,episode,kategoria,borito)
                  VALUES ('$cim','$evad','$episode','$kategoria','$borito')";
        mysqli_query($connection, $query);
        header("Location: index.php?page=8");
    }

    function deleteFilm($filmId) {
        $connection = connect();
        $filmId = mysqli_real_escape_string($connection, $filmId);
        $query = "DELETE FROM fillms WHERE id = '$filmId'";
        mysqli_query($connection, $query);
        mysqli_close($connection);
        header("Location: index.php?page=3");
    }

    function deleteSorozat($sorozatId) {
        $connection = connect();
        $sorozatId = mysqli_real_escape_string($connection, $sorozatId);
        $query = "DELETE FROM sorozatok WHERE id = '$sorozatId'";
        mysqli_query($connection, $query);
        mysqli_close($connection);
        header("Location: index.php?page=8");
    }


    function addKategoria($name) {
        $connection = connect();
        $name = mysqli_real_escape_string($connection, $name);
        $query = "INSERT INTO kategoria (name) VALUES ('$name')";
        mysqli_query($connection, $query);
        mysqli_close($connection);
        header("Location: index.php?page=4");
    }

    function getKategoria() {
        $connection = connect();
        $query = "SELECT * FROM kategoria";
        $result = mysqli_query($connection, $query);
        $kategoria = mysqli_fetch_all($result);
        mysqli_close($connection);
        if(!$kategoria) {
            die("<h2>Nincsen még kategória az adatbázisban!</h2>");
        }
        return $kategoria;
    }

   
    function importKategoriaFromCSV($file) {
        $handle = fopen($file, 'r');
        if($handle) {
            $connection = connect();
            while(($data = fgetcsv($handle, 1000, ',')) !== false) {
                $name = mysqli_real_escape_string($connection, $data[0]);
                $query = "INSERT INTO kategoria (name) VALUES ('$name')";
                mysqli_query($connection, $query);
            }
            fclose($handle);
            mysqli_close($connection);
            header("Location: index.php?page=4");
        } else {
            echo "Hiba történt a fájl megnyitása során.";
        }
    }

    function getFilmById($filmId) {
        $connection = connect();
        $filmId = mysqli_real_escape_string($connection, $filmId);
        $query = "SELECT f.id, f.cim, f.hossz, f.kategoria, f.borito, k.name AS kategoria_name
                  FROM fillms f
                  LEFT JOIN kategoria k ON f.kategoria = k.id
                  WHERE f.id = '$filmId'";
        $result = mysqli_query($connection, $query);
        $film = mysqli_fetch_assoc($result);
        mysqli_close($connection);
        return $film;
    }

    function getSorozatById($sorozatId) {
        $connection = connect();
        $sorozatId = mysqli_real_escape_string($connection, $sorozatId);
        $query = "SELECT s.id, s.cim, s.evad, s.episode, s.kategoria, s.borito, k.name AS kategoria_name
                  FROM sorozatok s
                  LEFT JOIN kategoria k ON s.kategoria = k.id
                  WHERE s.id = '$sorozatId'";
        $result = mysqli_query($connection, $query);
        $sorozat = mysqli_fetch_assoc($result);
        mysqli_close($connection);
        return $sorozat;
    }
    
    

    function updateFilm($filmId, $cim, $hossz, $kategoria) {
        $connection = connect();
        $filmId = mysqli_real_escape_string($connection, $filmId);
        $cim = mysqli_real_escape_string($connection, $cim);
        $hossz = mysqli_real_escape_string($connection, $hossz);
        $kategoria = mysqli_real_escape_string($connection, $kategoria);
        $query = "UPDATE fillms SET cim = '$cim', hossz = '$hossz', kategoria = '$kategoria' WHERE id = '$filmId'";
        mysqli_query($connection, $query);
        mysqli_close($connection);
    }

    function updateSorozat($sorozatId, $cim, $evad, $episode, $kategoria) {
        $connection = connect();
        $sorozatId = mysqli_real_escape_string($connection, $sorozatId);
        $cim = mysqli_real_escape_string($connection, $cim);
        $evad = mysqli_real_escape_string($connection, $evad);
        $episode = mysqli_real_escape_string($connection, $episode);
        $kategoria = mysqli_real_escape_string($connection, $kategoria);
        $query = "UPDATE sorozatok SET cim = '$cim', evad = '$evad', episode = '$episode', kategoria = '$kategoria' WHERE id = '$sorozatId'";
        mysqli_query($connection, $query);
        mysqli_close($connection);
    }
    
    function searchFilmByTitle($searchTerm) {
        $connection = connect();
        $searchTerm = mysqli_real_escape_string($connection, $searchTerm);
        $query = "SELECT f.id, f.cim, f.hossz, k.name AS kategoria, f.borito
                  FROM fillms f
                  LEFT JOIN kategoria k ON f.kategoria = k.id
                  WHERE f.cim LIKE '%$searchTerm%'";
        $result = mysqli_query($connection, $query);
        $films = mysqli_fetch_all($result);
        mysqli_close($connection);
        return $films;
    }
  
    function searchFilmByCategory($searchTerm) {
        $connection = connect();
        $searchTerm = mysqli_real_escape_string($connection, $searchTerm);
        $query = "SELECT f.id, f.cim, f.hossz, k.name AS kategoria, f.borito
                  FROM fillms f
                  LEFT JOIN kategoria k ON f.kategoria = k.id
                  WHERE k.name LIKE '%$searchTerm%'";
        $result = mysqli_query($connection, $query);
        $films = mysqli_fetch_all($result);
        mysqli_close($connection);
        return $films;
    }
   
    function searchFilmByLength($searchTerm) {
        $connection = connect();
        $searchTerm = mysqli_real_escape_string($connection, $searchTerm);
        $query = "SELECT f.id, f.cim, f.hossz, k.name AS kategoria, f.borito
                  FROM fillms f
                  LEFT JOIN kategoria k ON f.kategoria = k.id
                  WHERE f.hossz = '$searchTerm'";
        $result = mysqli_query($connection, $query);
        $films = mysqli_fetch_all($result);
        mysqli_close($connection);
        return $films;
    }


    function saveSawFilm($filmId, $userId, $sawFilm) {
        $connection = connect();

        $query = "SELECT * FROM sawfilm WHERE fid = '$filmId' AND uid = '$userId'";
        echo $query;
        $result = mysqli_query($connection, $query);
        $existingRecord = mysqli_fetch_assoc($result);
        

        if ($existingRecord) {


        } else {

            $insertQuery = "INSERT INTO sawfilm (fid, uid) VALUES ('$filmId', '$userId')";
            echo $insertQuery;
            mysqli_query($connection, $insertQuery);
        }
    
        mysqli_close($connection);
    }
    
    function getSeenFilms() {
        $connection = connect();
    
        $query = "SELECT f.* FROM fillms f INNER JOIN sawfilm sf ON f.id = sf.fid ";
        $result = mysqli_query($connection, $query);
        $films = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $films[] = $row;
        }
    
        mysqli_close($connection);
    
        return $films;
    }

    

    
?>