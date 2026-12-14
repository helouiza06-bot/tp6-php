<?php

require_once "06-connexion.php";

$sql = "SELECT * FROM products WHERE price > 300";

$statement = $pdo->query($sql);

$products = $statement->fetchAll(
    PDO::FETCH_ASSOC
);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Notre produits</title>

</head>

<body>

    <h1>Notre produits</h1>

    <?php if (count($products) > 0) { ?>

    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Total stock</th>
        </tr>

        <?php foreach ($products as $product) { ?>
            <tr>
                <td><?php echo $product["name"]; ?></td>
                <td><?php echo $product["price"]; ?> DH</td>
                <td><?php echo $product["quantity"]; ?></td>
                <td><?php echo $product["price"] * $product["quantity"]; ?> DH</td>
            </tr>
        <?php } ?>
    </table>

            

   <?php } else { ?>
        <p>Aucun produit trouvé.</p>
    <?php } ?>

</body>

</html>





<!-- [
    [
        "id" => 1,
        "name" => "Laptop",
        "price" => "8500.00",
        "quantity" => 2
    ],
    [
        "id" => 2,
        "name" => "Mouse",
        "price" => "200.00",
        "quantity" => 10
    ]
] -->


<!-- [
    0 => 1,
    "id" => 1,

    1 => "Laptop",
    "name" => "Laptop",

    2 => "8500",
    "price" => "8500"
] -->