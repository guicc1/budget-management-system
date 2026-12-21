<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $sel = mysqli_query($conn, "SELECT * FROM `depts` WHERE `status` = '1'");

    if(mysqli_num_rows($sel) > 0){
        while($r = mysqli_fetch_assoc($sel)){

            ?>
                <tr data-id="<?=$r["id"]?>">
                    <td><?=$r["dept"]?></td>
                    <td>
                        <button data-id="<?=$r["id"]?>" data-d="<?=$r["dept"]?>" title="Unarchive">
                            <img src="assets/unarch.png">
                        </button>
                        <button data-id="<?=$r["id"]?>" title="Delete">
                            <img src="assets/delete.png">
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