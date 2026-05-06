<?php
$data_file_path = "./data_json.json";



//! LOGICA AGGIUNTA di un nuovo disco

if (isset($_POST['title']) && !empty($_POST['title'])) {

    //^ lettura del file json: prima in stringa poi decodificato to php 
    $json_string = file_get_contents($data_file_path);
    $new_data_php_associative_array = json_decode($json_string, true);

    //^ update di un nuovo disco dai dati del form
    $new_disco_loader = [
        "title"  => $_POST['title'],
        "author" => $_POST['author'],
        "year"   => $_POST['year'],
        "poster" => $_POST['poster']
    ];

    //^ update del "database-php"
    $new_data_php_associative_array[] = $new_disco_loader;

    //^ conversione del database-php in quello universale json --> data_json.json
    $string_updated_to_json = json_encode($new_data_php_associative_array, JSON_PRETTY_PRINT);
    file_put_contents($data_file_path, $string_updated_to_json);

    //^ Rinderizzazione dell'user alla pagina per pulire il POST -->(evita doppie aggiunte quando si refresha) 
    header("Location: index.php");
}

// VISUALIZZAZIONE finale
$json_string = file_get_contents($data_file_path);
$dischi = json_decode($json_string, true);



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BoolSpoty Music Collections</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            background-color: #1e2d3b;
            color: white;
            font-family: sans-serif;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 40px;
            justify-content: center;
        }

        .card {
            background-color: #112030;
            padding: 20px;
            width: 200px;
            text-align: center;
            border-radius: 10px;
        }

        .card img {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            margin-bottom: 15px;
        }

        .card h3 {
            margin: 10px 0 5px 0;
            font-size: 1.2rem;
            color: #696116
        }

        .card p {
            margin: 0 0 10px 0;
            color: #a0a0a0;
            font-size: 0.9rem;
        }

        .card span {
            margin: 0 0 10px 0;
            color: #815333;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <div class="container">
        <?php

        foreach ($dischi as $disco) {
        ?>
            <div class="card">
                <img src="<?php echo $disco['poster']; ?>" alt="Cover di <?php echo $disco['title']; ?>">
                <h3><?php echo $disco['title']; ?></h3>
                <p><?php echo $disco['author']; ?></p>
                <span><?php echo $disco['year']; ?></span>
            </div>
        <?php
        }
        ?>
    </div>
    <hr>
    <form action="index.php" method="POST">
        <h3>Aggiungi un nuovo disco</h3>
        <input type="text" name="title" placeholder="Titolo" required>
        <input type="text" name="author" placeholder="Artista" required>
        <input type="number" name="year" placeholder="Anno" required>
        <input type="text" name="poster" placeholder="URL Immagine Cover" required>
        <button type="submit">Salva il tuo disco</button>
    </form>
</body>

</html>