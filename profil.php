<?php
ini_set('display_errors', 0);
session_start();
if (!isset($_SESSION['id']) || empty($_SESSION['id'])) {
    header("Location: login_form.php");
}

$connection = mysqli_connect('localhost', 'root', '', 'filmek', 3306);
$userId = $_SESSION['id'];

$query = "SELECT username, email, profil FROM users WHERE id = $userId";
$result = mysqli_query($connection, $query);
$adat = mysqli_fetch_assoc($result);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newUsername = $_POST['newUsername'];
    $newEmail = $_POST['newEmail'];
    $newPassword = $_POST['newPassword'];

    // Profilkép feldolgozása
    if (!empty($_FILES['new_profile_image']['name'])) {
        $targetDir = 'profil_kepek/'; // A képek mentésének mappája (helyettesítsd a saját mappaneveddel)
        $targetFile = $targetDir . basename($_FILES['new_profile_image']['name']);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Ellenőrizzük, hogy a feltöltött fájl kép-e
        $check = getimagesize($_FILES['new_profile_image']['tmp_name']);
        if ($check === false) {
            echo 'A kiválasztott fájl nem kép.';
            exit;
        }

        // Ellenőrizzük a fájl méretét (opcionális)
        $maxFileSize = 2 * 1024 * 1024; // Maximum 2 MB lehet a kép mérete
        if ($_FILES['new_profile_image']['size'] > $maxFileSize) {
            echo 'A kép mérete túl nagy. Maximum 2 MB lehet.';
            exit;
        }

        // Engedélyezett képformátumok ellenőrzése (opcionális)
        $allowedFormats = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowedFormats)) {
            echo 'Csak JPG, JPEG, PNG és GIF formátumok engedélyezettek.';
            exit;
        }

        // A kép áthelyezése a cél mappába
        if (move_uploaded_file($_FILES['new_profile_image']['tmp_name'], $targetFile)) {
            // A kép sikeresen feltöltve, elmentjük az új fájlnevet az adatbázisban
            $updateImageQuery = "UPDATE users SET profil = '$targetFile' WHERE id = $userId";
            if (mysqli_query($connection, $updateImageQuery)) {
                $message = 'A profilkép sikeresen frissítve.';
                $adat['profil'] = $targetFile;
            } else {
                $message = 'Hiba történt a profilkép frissítése során.';
            }
        } else {
            echo 'Hiba történt a kép feltöltése közben.';
        }
    }

    if (!empty($newPassword)) {
        $newPasswordHash = md5($newPassword);
       
        $updatePasswordQuery = "UPDATE users SET password = '$newPasswordHash' WHERE id = $userId";
        if (mysqli_query($connection, $updatePasswordQuery)) {
        $message = 'A jelszó sikeresen frissítve.';
        } else {
        $message = 'Hiba történt a jelszó frissítése során.';
        }
        }$updateQuery = "UPDATE users SET username = '$newUsername', email = '$newEmail' WHERE id = $userId";
        if (mysqli_query($connection, $updateQuery)) {
            $message = 'A profil sikeresen frissítve.';
            $adat['username'] = $newUsername;
            $adat['email'] = $newEmail;
        } else {
            $message = 'Hiba történt a profil frissítése során.';
        }
    }

    mysqli_close($connection);
    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <h1>Profil</h1>
        <hr>
        <?php if (!empty($message)): ?>
        <div class="alert <?php echo ($message === 'A profil sikeresen frissítve.' || $message === 'A jelszó sikeresen frissítve.' || $message === 'A profilkép sikeresen frissítve.') ? 'alert-success' : 'alert-danger'; ?>"
            role="alert">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-md-6">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="newUsername" class="form-label">Felhasználónév:</label>
                        <input type="text" id="newUsername" name="newUsername" class="form-control"
                            value="<?php echo $adat['username']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="newEmail" class="form-label">E-mail cím:</label>
                        <input type="email" id="newEmail" name="newEmail" class="form-control"
                            value="<?php echo $adat['email']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">Jelszó:</label>
                        <input type="password" id="newPassword" name="newPassword" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="newProfilePicture" class="form-label">Profilkép:</label>
                        <input type="file" id="newProfilePicture" name="new_profile_image" class="form-control">
                    </div><br>
                    <div class="col-md-6">
                        <h2>Aktuális profilkép:</h2>
                        <div class="rounded-circle" style="overflow: hidden; width: 200px; height: 200px;">
                            <img src="<?php echo $adat['profil']; ?>" alt="Profilkép"
                                style="width: 100%; height: auto;">
                        </div>
                    </div><br>

                    <button type="submit" class="btn btn-primary">
                        Módosítás</button>
                </form>
            </div>
        </div>
    </div>

</body>

</html>