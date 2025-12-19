<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Portfolio BAM</h1>
    <?php
        include 'config/connexion.php';

        $req = $bdd->query('SELECT * FROM categories');
        while($donnees = $req->fetch()){
            echo '<h2>'.$donnees['name'].'</h2>';

            $skills = $bdd->prepare("SELECT * FROM skills WHERE id_category = ?");
            $skills->execute([$donnees['id']]);
            while($skill = $skills->fetch())
                {
                echo '<p>'.$skill['nom'].'</p>';
            }
            $skills->closeCursor();
        }
        $req->closeCursor();

    ?>

</body>
</html>