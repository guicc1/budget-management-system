<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $sel = mysqli_query($conn, "SELECT
                                a.*,
                                a.id AS pid,
                                COALESCE(b.dept, 'Unassigned') AS dep
                                FROM `users` a
                                LEFT JOIN `depts` b ON a.dept = b.id
                                WHERE a.id != 1
                                AND a.status != 2");

    if(mysqli_num_rows($sel) > 0){
        while($r = mysqli_fetch_assoc($sel)){
            $full = ucfirst($r["last"] . ", " . $r["first"] . " " . substr($r["mid"], 0, 1) . ".");

            if($r["level"] === "1"){
                $level = "Administrator";
            }else{
                $level = "User";
            }

            ?>
                <tr data-id="<?=$r["pid"]?>" data-d="<?=$r["dep"]?>">
                    <td><?=$r["user"]?></td>
                    <td><?=$r["dep"]?></td>
                    <td>
                        <button data-id="<?=$r["pid"]?>" title="Edit">
                            <img src="assets/pencil.png">
                        </button>
                        <button data-id="<?=$r["pid"]?>" title="Archive">
                            <img src="assets/archive.png">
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