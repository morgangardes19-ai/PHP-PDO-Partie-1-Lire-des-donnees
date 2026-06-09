<?php
require_once "../../utils/db_connect.php";

$request = $db->query("SELECT * FROM clients JOIN cards on clients.cardNumber = cards.cardNumber  WHERE clients.card = 1 and cards.cardTypesId = 1");
$clientsCards = $request->fetchAll(PDO::FETCH_ASSOC);

?>

<?php require_once "../../_partials/_head.php" ?>

<h1>N'afficher que les clients possédant une carte de fidélité.</h1>
<ul>
    <?php foreach ($clientsCards as $client) { ?>
        <li><?= $client['lastName'] . " " . $client['firstName'] ?></li>
    <?php } ?>
</ul>

<?php require_once "../../_partials/_footer.php" ?>