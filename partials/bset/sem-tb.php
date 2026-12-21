<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    $select = "SELECT * FROM `sem` ORDER BY `id` ASC";
    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($rows = mysqli_fetch_assoc($res)){
                ?>
                    <tr data-s="3" data-id="<?=$rows["id"]?>">
                        <td><?=$rows["id"]?></td>
                        <td><?=$rows["sem"]?></td>
                    </tr>
                <?php
            }
        }else{
            ?>
                <tr>
                    <td colspan="2" disabled>No data</td>
                </tr>
            <?php
        }
    }
?>