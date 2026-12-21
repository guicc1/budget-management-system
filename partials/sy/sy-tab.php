<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $sel = mysqli_query($conn, "SELECT * FROM `sy` WHERE `status` IN ('0', '3') ORDER BY `sy` DESC");

    if(mysqli_num_rows($sel) > 0){
        while($r = mysqli_fetch_assoc($sel)){
            ?>
                <tr data-id="<?=$r["id"]?>">
                    <td>
                        <?=$r["sy"]?>
                    </td>
                    <td>
                        <button title="Delete" data-id="<?=$r["id"]?>" data-sy="<?=$r["sy"]?>">
                            <img src="../../assets/delete.png"/>
                        </button>
                    </td>
                </tr>
            <?php
        }
    }else{
        ?>
            <tr data-no>
                <td colspan="2">
                    No data
                </td>
            </tr>
        <?php
    }
?>