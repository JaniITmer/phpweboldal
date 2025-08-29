<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>Document</title>
    <style>
        .form-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .form-container form {
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>
    <div class="container form-container">
        <form class="shadow p-3 mb-3 w-450" action="addKategoria.php" method="POST">
            <h4 class="display-4 fs-1">Új kategória hozzáadása</h4>
            <div class="mb-3">
                <label class="form-label">Kategória</label>
                <input type="text" class="form-control" name="name">
            </div>
            <button type="submit" class="btn btn-primary">Hozzáadás</button>
        </form>

        <form class="shadow p-3 w-450" action="importKategoria.php" method="POST" enctype="multipart/form-data">
            <h4 class="display-4 fs-1">Kategória hozzáadása fájl feltöltéssel</h4>
            <div class="mb-3">
                <label class="form-label">Válassz fájlt</label>
                <input type="file" class="form-control" name="csv_file">
            </div>
            <button type="submit" class="btn btn-primary">Feltöltés</button>
        </form>
    </div>
</body>

</html>
