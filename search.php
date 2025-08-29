
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <title>Keresés</title>
</head>

<body>
    <div class="container">
        <h1>Keresés</h1>
        <form id="searchForm" method="GET">
            <div class="mb-3">
                <label for="search" class="form-label">Keresési kifejezés</label>
                <input type="text" class="form-control" id="search" name="search" required>
            </div>
            <div class="mb-3">
                <label for="searchType" class="form-label">Keresési típus</label>
                <select class="form-select" id="searchType" name="searchType" required>
                    <option value="title">Cím</option>
                    <option value="category">Kategória</option>
                    <option value="length">Hossz</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Keresés</button>
        </form>

        <div id="searchResults" class="mt-4">
            <?php if (isset($_GET['search'])): ?>
            <?php if (count($films) > 0): ?>
            <h2>Találatok</h2>
            <div class="row">
                <?php foreach($films as $film): ?>
                <div class="col-md-4">
                    <div class="card">
                        <img src="<?php echo $film[4]; ?>" alt="Borítókép" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $film[1]; ?></h5>
                            <p class="card-text">Hossz: <?php echo $film[2]; ?> perc</p>
                            <p class="card-text">Kategória: <?php echo $film[3]; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="alert alert-danger" role="alert">
                Nincs találat.
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <script>
    $(document).ready(function() {
        $('#searchForm').submit(function(e) {
            e.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                type: 'GET',
                url: 'search_result.php',
                data: formData,
                success: function(response) {
                    $('#searchResults').html(response);
                }
            });

        });
    });
    </script>
</body>

</html>