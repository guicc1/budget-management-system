<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $sel = mysqli_query($conn, "SELECT *, a.id AS `pid`, b.dept AS `dep` FROM `users` a INNER JOIN `depts` b ON a.dept = b.id WHERE a.id != '1' AND a.status = '2' AND b.status = '0'");

    if(mysqli_num_rows($sel) > 0){
        while($r = mysqli_fetch_assoc($sel)){
            $full = ucfirst($r["last"] . ", " . $r["first"] . " " . substr($r["mid"], 0, 1) . ".");

            if($r["level"] === "1"){
                $level = "Administrator";
            }else{
                $level = "User";
            }

            ?>
                <tr data-id="<?=$r["pid"]?>">
                    <td><?=$r["user"]?></td>
                    <td><?=$full?></td>
                    <td>
                        <button data-id="<?=$r["pid"]?>" data-user="<?=$r["user"]?>" data-d="<?=$r["user"] . " " . $full?>" title="Unarchive">
                            <img src="assets/unarch.png">
                        </button>
                        <button data-id="<?=$r["pid"]?>" data-d="<?=$r["user"] . " " . $full?>" title="View" data-r>
                            <img src="assets/see.png">
                        </button>
                    </td>
                </tr>
            <?php
        }
    }else{
        ?>
            <tr data-no>
                <td colspan="5"> No data available</td>
            </tr>
        <?php
    }
?>