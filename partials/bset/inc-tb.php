<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    $select = "SELECT *, a.id AS `aid`, b.src AS `fund_src` FROM `income_src` a JOIN `fund_src` b 
                ON a.fund_src = b.id";
    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($rows = mysqli_fetch_assoc($res)){
                ?>
                    <tr data-s="2" data-id="<?=$rows["aid"]?>">
                        <td><?=$rows["aid"]?></td>
                        <td><?=$rows["fund_src"]?></td>
                        <td><?=$rows["title"]?></td>
                        <td><?=!empty($rows["descr"]) ? $rows["descr"] : "---"?></td>
                        <td>
                            <button id="<?=$rows["aid"]?>" data-n="<?=$rows["title"]?>" title="Remove">
                                <img src="assets/delete.png">
                            </button>
                        </td>
                    </tr>
                <?php
            }
        }else{
            ?>
                <tr>
                    <td colspan="5" disabled>No data</td>
                </tr>
            <?php
        }
    }
?>