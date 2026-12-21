<?php

    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . " " . date("Y");
    }

    if(isset($_POST["filter"])){
        if($_POST["filter"] !== ""){
            $id = $_POST["filter"];

            if($id != "0"){
                $sel = "SELECT 
                        b.class AS `ppa`,
                        SUM(CASE WHEN a.xpn_class = 1 THEN a.total ELSE 0 END) AS `ps`,
                        SUM(CASE WHEN a.xpn_class = 2 THEN a.total ELSE 0 END) AS `mooe`,
                        SUM(CASE WHEN a.xpn_class = 3 THEN a.total ELSE 0 END) AS `co`,
                        SUM(a.total) AS `totals`
                        FROM `receipts` a
                        INNER JOIN `bgt_class` b
                        ON a.bgt_class = b.id
                        WHERE a.fund_src = '$id' AND a.sy = '$sy' AND a.status = '0'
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
            }else if($id == "0"){
                $sel = "SELECT 
                        b.class AS `ppa`,
                        SUM(CASE WHEN a.xpn_class = 1 THEN a.total ELSE 0 END) AS `ps`,
                        SUM(CASE WHEN a.xpn_class = 2 THEN a.total ELSE 0 END) AS `mooe`,
                        SUM(CASE WHEN a.xpn_class = 3 THEN a.total ELSE 0 END) AS `co`,
                        SUM(a.total) AS `totals`
                        FROM `receipts` a
                        INNER JOIN `bgt_class` b
                        ON a.bgt_class = b.id
                        WHERE a.sy = '$sy' AND a.status = '0'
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
            }
        }
    }else{
        $sel = "SELECT 
                b.class AS `ppa`,
                SUM(CASE WHEN a.xpn_class = 1 THEN a.total ELSE 0 END) AS `ps`,
                SUM(CASE WHEN a.xpn_class = 2 THEN a.total ELSE 0 END) AS `mooe`,
                SUM(CASE WHEN a.xpn_class = 3 THEN a.total ELSE 0 END) AS `co`,
                SUM(a.total) AS `totals`
                FROM `receipts` a
                INNER JOIN `bgt_class` b
                ON a.bgt_class = b.id
                WHERE a.sy = '$sy' AND a.status = '0'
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
    }
?>