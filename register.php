<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'];
        
            if (strlen($password) < 8) {
                $error = "A jelszónak legalább 8 karakter hosszúnak kell lennie!";
                header("Location: register_form.php?error=" . urlencode($error));
                exit();
            }
        
            if (!preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
                $error = "A jelszónak tartalmaznia kell legalább egy nagybetűt és egy számot!";
                header("Location: register_form.php?error=" . urlencode($error));
                exit();
            }
        
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = md5($_POST['password']);
            $permission = $_POST['permission'];
        
            $profileImagePath = null;
            if (!empty($_FILES['profile_image']['name'])) {
                $profileImageName = $_FILES['profile_image']['name'];
                $profileImageTmpName = $_FILES['profile_image']['tmp_name'];
                $profileImageError = $_FILES['profile_image']['error'];
        
                if ($profileImageError === UPLOAD_ERR_OK) {
                    $targetDir = "profil_kepek/";
                    $profileImagePath = $targetDir . basename($profileImageName);
                    move_uploaded_file($profileImageTmpName, $profileImagePath);
                } else {
                    $error = "Hiba történt a kép feltöltése közben.";
                    header("Location: register_form.php?error=" . urlencode($error));
                    exit();
                }
            }
        
            require_once("mydatabase.php");
            add_user($username, $email, $password, $permission, $profileImagePath);
            header("Location: register_form.php?msg=Sikeres+regisztráció!");
            exit();
        }
    

?>
