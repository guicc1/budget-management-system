<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                INNER JOIN `fund_src` b ON a.fund_src = b.id
                INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                INNER JOIN `uacs` d ON a.uacs = d.id
                INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                WHERE a.status = '1'
                ORDER BY a.id DESC";
    $result = mysqli_query($conn, $select);

    if($result){
        if(mysqli_num_rows($result) > 0){
            while($rows = mysqli_fetch_assoc($result)){
                ?>
                    <tr>
                        <td><?=$rows["sy"]?></td>
                        <td><?=$rows["src"]?></td>
                        <td><?=$rows["campus"]?></td>
                        <td><?=$rows["xpn"]?></td>
                        <td><?=$rows["serv"]?></td>
                        <td><?=$rows["code"]?></td>
                        <td><?=$rows["bgt"]?></td>
                        <td><?=number_format($rows["total"], 2)?></td>
                        <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                        <td>
                            <button id="del" data-id="<?=$rows["rid"]?>" title="Unarchive">
                                <img src="assets/unarch.png">
                            </button>

                            <button id="del" data-id="<?=$rows["rid"]?>" title="Delete">
                                <img src="assets/delete.png">
                            </button>
                        </td>
                    </tr>
                <?php
            }
        }else{
            ?>
                <tr>
                    <td colspan="11" style="text-align: center"> No data available.</td>
                </tr>
            <?php
        }
    }
?>