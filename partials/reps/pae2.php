<table>
    <thead>
        <th>Program Project Activity (PPA)</th>
        <th>Personal Services</th>
        <th>Maintenance and Other Operating Expenses</th>
        <th>Capital Outlay</th>
        <th>Total</th>
    </thead>
    <tbody>
        <?php
            if(isset($_SESSION["sy"])){
                $sy = $_SESSION["sy"];
            }else{
                $sy = date("Y") - 1 . " " . date("Y");
            }

            $sel = "SELECT 
                b.class AS `ppa`,
                SUM(CASE WHEN a.xpn_class = 1 THEN a.total ELSE 0 END) AS `ps`,
                SUM(CASE WHEN a.xpn_class = 2 THEN a.total ELSE 0 END) AS `mooe`,
                SUM(CASE WHEN a.xpn_class = 3 THEN a.total ELSE 0 END) AS `co`,
                SUM(a.total) AS `totals`
                FROM `receipts` a
                INNER JOIN `bgt_class` b
                ON a.bgt_class = b.id
                WHERE `sy` = '$sy'
                GROUP BY a.bgt_class
                ORDER BY a.bgt_class ASC";


            $res = mysqli_query($conn, $sel);

            if($res){
                if(mysqli_num_rows($res) > 0){
                    while($rows = mysqli_fetch_assoc($res)){
                        ?>
                            <tr>
                                <td><?=$rows["ppa"]?></td>
                                <td><?=number_format($rows["ps"], 2)?></td>
                                <td><?=number_format($rows["mooe"], 2)?></td>
                                <td><?=number_format($rows["co"], 2)?></td>
                                <td><?=number_format($rows["totals"], 2)?></td>
                            </tr>
                        <?php
                    }
                }else{
                    ?>
                        <tr>
                            <td colspan="6">
                                No data available
                            </td>
                        </tr>
                    <?php
                }
            }
        ?>
    </tbody>
</table>