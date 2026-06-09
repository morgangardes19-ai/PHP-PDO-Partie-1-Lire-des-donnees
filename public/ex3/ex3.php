<?php 
require_once "../../utils/db_connect.php";

// var_dump($db);

$request = $db->query("SELECT * FROM clients LIMIT 20");


$clients20 = $request->fetchAll(PDO::FETCH_ASSOC);

// var_dump($clients20);
?>

<?php require_once "../../_partials/_head.php" ?>

    <h1>Afficher les 20 premiers clients.</h1>
<ul>
    <?php foreach($clients20 as $client) { ?>
    <li><?= $client['lastName'] . " " . $client ['firstName'] ?></li>
    <?php } ?>
</ul>

<?php require_once "../../_partials/_footer.php" ?>