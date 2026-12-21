<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    $select = "SELECT *, a.id AS pid, d.sem AS curr
                FROM tuition a INNER JOIN sem d ON d.id = a.sem
                WHERE `status` = '1'
                ORDER BY `sy` DESC";
                
    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($rows = mysqli_fetch_assoc($res)){
                ?>
                    <tr data-id="<?=$rows["pid"]?>">
                        <td><?=$rows["sy"]?></td>
                        <td><?=$rows["sem"]?></td>
                        <td><?=number_format($rows["amt"], 2)?></td>
                        <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                        <td>
                            <button data-id="<?=$rows["pid"]?>" data-d="<?=$rows["sem"]?>" title="Unarchive">
                                <img src="assets/unarch.png">
                            </button>
                            <button data-id="<?=$rows["pid"]?>" data-d="<?=$rows["sem"]?>" title="Delete">
                                <img src="assets/delete.png">
                            </button>
                        </td>
                    </tr>
                <?php
            }
        }else{
            ?>
                <tr>
                    <td colspan="5">
                        No data available
                    </td>
                </tr>
            <?php
        }
    }
?>

