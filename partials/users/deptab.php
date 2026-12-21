<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $select = "SELECT * FROM `depts` WHERE `status` = '0' AND `id` != '1'";

    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($rows = mysqli_fetch_assoc($res)){
                ?>
                    <tr id="<?=$rows["id"]?>">
                        <td><?=$rows["dept"]?></td>
                        <td>
                            <button data-id="<?=$rows["id"]?>" data-i="<?=$rows["dept"]?>" title="Edit">
                                <img src="assets/pencil.png">
                            </button>
                            <button data-id="<?=$rows["id"]?>" data-i="<?=$rows["dept"]?>" title="Delete">
                                <img src="assets/archive.png">
                            </button>
                        </td>
                    </tr>
                <?php
            }
        }else{
            ?>
                <tr>
                    <td colspan="2">
                        No data available
                    </td>
                </tr>
            <?php
        }
    }
?>