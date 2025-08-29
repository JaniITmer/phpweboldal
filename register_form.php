
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <div class="d-flex justify-content-center align-items-center vh-100">

        <form class="shadow w-450 p-3" action="register.php" method="post" enctype="multipart/form-data">

            <h4 class="display-4 fs-1">Regisztráció</h4><br>    
          

            <?php if(isset($_GET['msg'])){ ?>
            <div class="alert alert-success" role="alert">
                <?php echo $_GET['msg']; ?>
            </div>
            <?php } ?>

            <?php if(isset($_GET['error'])){ ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $_GET['error']; ?>
            </div>
            <?php } ?>

            <div class="mb-3">
                <label class="form-label">Felhasználónév</label>
                <input type="text" class="form-control" name="username">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password">
            </div>

            <div class="mb-3">
                <label class="form-label">Profil kép</label>
                <input type="file" class="form-control" name="profile_image" s>
            </div>

            <div class="mb-3">
                <label class="form-label">Jogosultsági körök</label>
                <select class="form-select" name="permission">
                    <option disabled hidden selected>Válasszon jogosultásgot..</option>
                    <option value="admin">Adminisztrátor</option>
                    <option value="user">Felhasználó</option>
                </select>
            </div>

     

            <button type="submit" class="btn btn-primary">Regisztráció</button>
            <button type="reset" class="btn btn-primary">Alaphelyzet</button><br>
            <span>Már van fiókod?</span><a href="login_form.php">Jelentkezz be!</a>
        </form>
        
    </div>
</body>
</html>