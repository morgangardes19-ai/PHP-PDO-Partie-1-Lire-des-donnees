<?php
require_once "../../utils/db_connect.php";

$request = $db->query("SELECT *
FROM clients
JOIN cards on clients.cardNumber = cards.cardNumber");
$clientsInfos = $request->fetchAll(PDO::FETCH_ASSOC);

// var_dump($clientsInfos);
?>

<?php require_once "../../_partials/_head.php" ?>

<h1>Afficher tous les clients comme ceci : <br>

    - Nom : Nom de famille du client <br>

    - Prénom : Prénom du client <br>

    - Date de naissance : Date de naissance du client <br>

    - Carte de fidélité : Oui (Si le client en possède une) ou Non (s'il n'en possède pas) <br>

    - Numéro de carte : Numéro de la carte fidélité du client s'il en possède une.</h1>

<p>
    <hr>
    <?php foreach ($clientsInfos as $info) { ?>
        <li>Nom : <?= $info['lastName'] ?></li>
        <li>Prénom : <?= $info['firstName'] ?></li>
        <li>Date de naissance : <?= $info['birthDate'] ?></li>

        <li>Carte de fidélité :
            <?php if ($info['cardTypesId'] === 1) {
                echo "Oui";
            } else {
                echo "Non";
            } ?>

        <li>Numéro de carte :
            <?php
            if ($info['cardTypesId'] === 1) {
                echo $info['cardNumber'];
            } else {
                echo "NULL";
            }
            ?></li>
        <hr>
    <?php } ?>
</p>

<?php require_once "../../_partials/_footer.php" ?>