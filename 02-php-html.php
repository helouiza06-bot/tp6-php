<?php

$nom = "Hajar";
$age = 21;
$ville = "Agadir";

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>PHP et HTML</title>
</head>

<body>

    <h1>Présentation de l'étudiante</h1>

    <p>
        Bonjour
        <?php echo $nom; ?>
    </p>

    <p>
        Vous avez
        <?php echo $age; ?>
        ans.
    </p>

    <p>
        Votre ville est :
        <?php echo $ville; ?>
    </p>

</body>

</html>