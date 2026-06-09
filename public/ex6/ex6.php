<?php
require_once "../../utils/db_connect.php";

$request = $db->query("SELECT title, performer, shows.date, startTime, duration FROM shows ORDER BY title ASC");
$showsInfos = $request->fetchAll(PDO::FETCH_ASSOC);

function timeToSeconds(string $time): int {
    [$hours, $minutes, $seconds] = explode(':', $time);
    return ((int)$hours * 3600) + ((int)$minutes * 60) + (int)$seconds;
}

function secondsToTime(int $seconds): string {
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $seconds = $seconds % 60;
    return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
}
?>

<?php require_once "../../_partials/_head.php" ?>

<h1>- Afficher le titre de tous les spectacles ainsi que l'artiste, la date et l'heure. Trier les titres par ordre alphabétique. <br>
    - Afficher les résultat comme ceci : Spectacle par artiste, la date et l'heure.</h1>

<hr>
<ul>
    <?php foreach ($showsInfos as $info) { ?>
        <?php
        $heureDeFin = secondsToTime(timeToSeconds($info['startTime']) + timeToSeconds($info['duration']));
        ?>
        <li><?= $info['title'] . ", par l'artiste : " . $info['performer'] ?><br>
            - Date : <?= $info['date'] ?><br>
        - Heure de départ : <?= $info['startTime']  ?> - <?= $heureDeFin ?> </li><br>
    <?php } ?>
</ul>

<?php require_once "../../_partials/_footer.php" ?>