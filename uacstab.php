<?php
    include( __DIR__ . "/partials/db_conn.php");

    if(isset($_POST["settab"])){
        $id = $_POST["settab"];

        $select = "SELECT *, a.id AS `pid`, a.class AS `class`, b.class AS `xpn` FROM `uacs` a
                INNER JOIN `xpn_class` b
                ON a.class = b.id
                WHERE a.class = '$id'
                ORDER BY a.serv ASC";

        $res = mysqli_query($conn, $select);

        if($res){
            if(mysqli_num_rows($res) > 0){
                while($rows = mysqli_fetch_assoc($res)){
                    ?>
                        <tr data-id="<?=$rows["pid"]?>" data-c="<?=$rows["class"]?>">
                            <td><?=$rows["code"]?></td>
                            <td><?=$rows["serv"]?></td>
                            <td>
                                <button id="<?=$rows["pid"]?>" title="Remove">
                                    <img src="assets/delete.png">
                                </button>
                            </td>
                        </tr>
                    <?php
                }
            }else{
                ?>
                    <tr data-no>
                        <td colspan="4" disabled>No sub-class added yet</td>
                    </tr>
                <?php
            }
        }
    }else{
        ?>
            <tr data-no>
                <td colspan="4" disabled>Select an expense class</td>
            </tr>
        <?php
    }
?>