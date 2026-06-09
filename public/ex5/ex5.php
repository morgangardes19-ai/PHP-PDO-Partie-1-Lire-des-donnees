<?php
require_once "../../utils/db_connect.php";

// var_dump($db);

// $lastName[0] = "M";
$request = $db->query("SELECT * FROM clients WHERE clients.lastName LIKE 'M%' ORDER BY lastName ASC");
$clientsLastName = $request->fetchAll(PDO::FETCH_ASSOC);

// $request->execute([
//     ":clients.lastName" => $lastName
// ]);


// var_dump($clientsLastName);
?>

<?php require_once "../../_partials/_head.php" ?>

<h1>Afficher uniquement le nom et le prénom de tous les clients dont le nom commence par la lettre "M". Trier les noms par ordre alphabétique. Les afficher comme ceci : </h1><br>
<p>
    <hr>
    <?php foreach ($clientsLastName as $client) { ?>
        - Nom : <?= $client['lastName'] ?><br>
        - Prénom : <?= $client['firstName'] ?><br>
        <hr>
    <?php } ?>
</p>

<?php require_once "../../_partials/_footer.php" ?>