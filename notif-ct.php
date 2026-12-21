<?php
    include(__DIR__ . "/partials/db_conn.php");

    $reqs = mysqli_query($conn, "SELECT COUNT(*) AS `reqs` FROM `reqs` WHERE `status` = 0");
            $count = mysqli_fetch_assoc($reqs);

    echo $count["reqs"];
?>