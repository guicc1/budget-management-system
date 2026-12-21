<table>
    <thead>
        <th>Fund Source</th>
        <th>Total</th>
    </thead>
    <tbody>
        <?php
            include(__DIR__ . "/../../partials/db_conn.php");

            if(isset($_SESSION["sy"])){
                $sy = $_SESSION["sy"];
            }else{
                $sy = date("Y") - 1 . " " . date("Y");
            }

            $sel = "SELECT *,
                        a.fund_src,
                        SUM(a.amt) AS budget_total,
                        CASE 
                            WHEN a.fund_src = 1 
                            THEN SUM(a.amt) + COALESCE((SELECT (SUM(`amt`) - (SUM(`amt`) * 0.3) - (SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1) FROM `tuition` WHERE `sy` = '$sy'), 0)
                            ELSE SUM(a.amt)
                        END AS total
                    FROM budgets a
                    INNER JOIN fund_src b ON b.id = a.fund_src
                    WHERE 
                    a.fund_src IS NOT NULL AND a.fund_src != '' 
                    AND 
                    a.income_src IS NOT NULL AND a.income_src != ''
                    AND
                    a.sy = '$sy'
                    GROUP BY a.fund_src";

            $q = mysqli_query($conn, $sel);

            if($q && mysqli_num_rows($q) > 0){
                while($r = mysqli_fetch_assoc($q)){
                    ?>
                        <tr>
                            <td>
                                <?=$r["src"]?>
                            </td>
                            <td>
                                <?=number_format($r["total"], 2)?>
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
        ?>
    </tbody>
</table>
<table>
    <thead>
        <th>Category</th>
        <th>Total</th>
    </thead>
    <tbody>
        <?php

            $inc = mysqli_query($conn, "SELECT
                        COALESCE(b.total_budgets + t.total_tuition, 0) AS total_gaa
                    FROM
                        (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `sy` = '$sy') b,
                        (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy') t");
    
            $tinc = mysqli_fetch_assoc($inc);

            $bal = mysqli_query($conn, "SELECT
                        COALESCE(((b.total_budgets + t.total_tuition) - r.total_receipt) - r1.reqs_tots, (b.total_budgets + t.total_tuition)) AS balance
                        FROM
                        (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `sy` = '$sy') b,
                        (SELECT COALESCE(SUM(total), 0) AS total_receipt FROM receipts WHERE `sy` = '$sy') r,
                        (SELECT COALESCE(SUM(amt), 0) AS reqs_tots FROM reqs WHERE `status` IN ('1', '4')) r1,
                        (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy') t");
    
            $tbal = mysqli_fetch_assoc($bal);
        ?>

        <tr>
            <td>
                GAA
            </td>
            <td>
                <?= max(0, number_format($tinc["total_gaa"], 2)) ?>
            </td>
        </tr>
        <tr>
            <td>
                Balances
            </td>
            <td>
                <?= max(0, number_format($tbal["balance"], 2)) ?>
            </td>
        </tr>
    </tbody>
</table>