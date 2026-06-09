<?php
require_once "../../utils/db_connect.php";

// var_dump($db);

$request = $db->query("SELECT * FROM clients");

$clients = $request->fetchAll(PDO::FETCH_ASSOC);

// var_dump($clients);


?>

<?php  require_once "../../_partials/_head.php";  ?>


    <h1>Affichage de la liste des clients :</h1>
    <hr>

    <ul>
        <?php foreach ($clients as $client) { ?>
            <li><?= $client['lastName'] . " " . $client['firstName'] ?></li>
        <?php } ?>
    </ul>

<?php require_once "../../_partials/_footer.php"; ?>