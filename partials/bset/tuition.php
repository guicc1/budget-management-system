<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . "-" . date("Y");
    }
?>
<div>
    <div>
        <table>
            <thead>
                <th>School Year</th>
                <th>Semester</th>
                <th>Amount</th>
                <th>Last Updated</th>
                <th>Action</th>
            </thead>
            <tbody>
                <?php
                    $select = "SELECT *, a.id AS pid, d.sem AS curr
                                FROM tuition a INNER JOIN sem d ON d.id = a.sem
                                WHERE `status` = '0' AND `sy` = '$sy'";
                                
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
                                            <button data-id="<?=$rows["pid"]?>" data-d="<?= $rows["sy"] . " (" .$rows["sem"] . ")"?>">
                                                <img src="assets/archive.png">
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
            </tbody>
        </table>
    </div>
</div>
<div>
    <table data-tfoot>
        <tbody>
            <?php
                $total = mysqli_query($conn, "SELECT SUM(`amt`) AS `totals` FROM `tuition` WHERE `sy` = '$sy' AND `status` = '0'");
                $q = mysqli_fetch_assoc($total);
            ?>
            <tr>
                <td title="30% SUC Wide Common Fund">30% :</td>
                <td title="30% SUC Wide Common Fund"> 
                    <?=number_format($q["totals"] * 0.3, 2)?>
                </td>
                <td title="10% Mandatory Reserve">10% :</td>
                <td title="10% Mandatory Reserve"> 
                    <?=number_format(($q["totals"] - ($q["totals"] * 0.3)) * 0.10, 2)?>
                </td>
                <td title="Net Tuition Fees after deduction">Final Total :</td>
                <td title="Net Tuition Fees after deduction"> 
                    <?php
                        $a = $q["totals"] * 0.3;
                        $b = ($q["totals"] - ($q["totals"] * 0.3)) * 0.10;
                        $c = $q["totals"];

                        echo number_format(max(0, $c - $b - $a), 2);
                    ?>
                </td>
            </tr>
        </tbody>
    </table>
</div>

