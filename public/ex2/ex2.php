<?php
require_once "../../utils/db_connect.php";

// var_dump($db);


$request = $db->query("SELECT * FROM shows");
$titles = $request->fetchAll(PDO::FETCH_ASSOC);

// var_dump($titles);
?>

<?php require_once "../../_partials/_head.php" ?>

    <h1>Afficher tous les types de spectacles possibles.</h1>
    <hr>

    <ul>
        <?php foreach ($titles as $title) { ?>
            <li><?= $title['title'] ?></li>
        <?php } ?>
    </ul>

<?php "../../_partials/_footer.php" ?>