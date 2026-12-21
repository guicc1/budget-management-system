<table>
    <thead>
        <th>Semester</th>
        <th>Total</th>
    </thead>
    <tbody>
        <?php
            if(isset($_SESSION["sy"])){
                $sy = $_SESSION["sy"];
            }else{
                $sy = date("Y") - 1 . " " . date("Y");
            }

            include(__DIR__ . "/../../partials/db_conn.php");

            $select = "SELECT *, a.id AS pid, d.sem AS curr
                        FROM tuition a INNER JOIN sem d ON d.id = a.sem
                        WHERE `sy` = '$sy'";
                        
            $res = mysqli_query($conn, $select);

            if($res){
                if(mysqli_num_rows($res) > 0){
                    while($rows = mysqli_fetch_assoc($res)){
                        ?>
                            <tr data-id="<?=$rows["pid"]?>">
                                <td><?=$rows["sem"]?></td>
                                <td><?=number_format($rows["amt"], 2)?></td>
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
<table>
    <thead>
        <th>30% SUC Wide Common Fund</th>
        <th>10% Mandatory Reserve</th>
        <th>Net Tuition</th>
    </thead>
    <tbody>
        <?php

            $total = mysqli_query($conn, "SELECT SUM(`amt`) AS `totals` FROM `tuition` WHERE `sy` = '$sy'");
            $q = mysqli_fetch_assoc($total);
        ?>
            
        <tr>
            <td>
                <?=number_format($q["totals"] * 0.3, 2)?>
            </td>
            <td>
                <?=number_format(($q["totals"] - ($q["totals"] * 0.3)) * 0.10, 2)?>
            </td>
            <td> 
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