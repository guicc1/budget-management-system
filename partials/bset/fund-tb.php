<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    $select = "SELECT * FROM `fund_src`";
    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($rows = mysqli_fetch_assoc($res)){
                ?>
                    <tr data-s="1" data-id="<?=$rows["id"]?>">
                        <td><?=$rows["id"]?></td>
                        <td><?=$rows["src"]?></td>
                        <td>
                            <button id="<?=$rows["id"]?>" data-n="<?=$rows["src"]?>" title="Remove">
                                <img src="assets/delete.png">
                            </button>
                        </td>
                    </tr>
                <?php
            }
        }else{
            ?>
                <tr>
                    <td colspan="3" disabled>No data</td>
                </tr>
            <?php
        }
    }
?>