<div>
    <table>
        <thead>
            <th>Fund Source</th>
            <th>Campus</th>
            <th>Expense Class</th>
            <th>Sub-Expense</th>
            <th>UACS Code</th>
            <th>Classification</th>
            <th>Amount</th>
        </thead>
        <tbody>
            <?php
                if(isset($_SESSION["sy"])){
                    $sy = $_SESSION["sy"];
                }else{
                    $sy = date("Y") - 1 . " " . date("Y");
                }

                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                    INNER JOIN `fund_src` b ON a.fund_src = b.id
                    INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                    INNER JOIN `uacs` d ON a.uacs = d.id
                    INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                    WHERE `sy` = '$sy'
                    ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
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
        </tbody>
    </table>
</div>