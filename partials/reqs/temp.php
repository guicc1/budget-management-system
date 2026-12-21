<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_SESSION["logid"])){
        $user = $_SESSION["logid"];
    }

    $sel = mysqli_query($conn, "SELECT *, a.id AS `pid`, b.class AS `bcls`, c.src AS `fsrc`, 
                                d.class AS `xcls` 
                                FROM `reqs` a
                                INNER JOIN `bgt_class` b ON a.bgt = b.id
                                INNER JOIN `fund_src` c ON a.fund_src = c.id
                                INNER JOIN `xpn_class` d ON a.xpn = d.id
                                WHERE `status` = '0' OR `status` = '3'");

    if(mysqli_num_rows($sel) > 0){
        while($rows = mysqli_fetch_assoc($sel)){

            $status = $rows["status"];

            if($status === "1"){
                $stat = "Approved";
            }else if($status === "2"){
                $stat = "Denied";
            }else if($status === "0" || $status === "3"){
                $stat = "Pending";
            }

            ?>
                <tr data-id="<?=$rows["pid"]?>">
                    <td><?=$rows["req_date"]?></td>
                    <td><?=$rows["acq_date"]?></td>
                    <td><?=$rows["office"]?></td>
                    <td><?=$rows["fsrc"]?></td>
                    <td><?=$rows["xcls"]?></td>
                    <td><?=$rows["bcls"]?></td>
                    <td><?=number_format($rows["amt"], 2)?></td>
                    <td><?=$rows["details"]?></td>
                    <td><?=$stat?></td>
                    <td>
                        <button data-id="<?=$rows["pid"]?>">
                            <img src="../assets/approve.png">
                        </button>
                        
                        <button data-id="<?=$rows["pid"]?>">
                            <img src="../assets/deny.png">
                        </button>
                    </td>
                </tr>
            <?php
        }
    }else{
        ?>
            <tr>
                <td colspan="13" data-no>
                    No requests available
                </td>
            </tr>
        <?php
    }
?>
