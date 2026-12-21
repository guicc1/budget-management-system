<?php
    include( __DIR__ . "/partials/db_conn.php");

    $select = "SELECT * FROM `xpn_class` ORDER BY `class` ASC";
    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($rows = mysqli_fetch_assoc($res)){
                ?>
                    <tr data-id="<?=$rows["id"]?>">
                        <td><?=$rows["class"]?></td>
                    </tr>
                <?php
            }
        }else{
            ?>
                <tr data-no>
                    <td colspan="3" disabled>No data</td>
                </tr>
            <?php
        }
    }
?>