<?php
    include( __DIR__ . "/partials/db_conn.php");

    $select = "SELECT * FROM `bgt_class`";
    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($rows = mysqli_fetch_assoc($res)){
                ?>
                    <tr data-id="<?=$rows["id"]?>">
                        <td><?=$rows["class"]?></td>
                        <td>
                            <button id="<?=$rows["id"]?>" title="Remove">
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