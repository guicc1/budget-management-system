<table>
    <thead>
        <th>Fund Source</th>
        <th>Amount</th>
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
                            THEN SUM(a.amt) + COALESCE((SELECT (SUM(`amt`) - (SUM(`amt`) * 0.3) - (SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1) FROM `tuition`), 0)
                            ELSE SUM(a.amt)
                        END AS total
                    FROM budgets a
                    INNER JOIN fund_src b ON b.id = a.fund_src
                    WHERE 
                    a.fund_src IS NOT NULL AND a.fund_src != '' 
                    AND 
                    a.income_src IS NOT NULL AND a.income_src != ''
                    AND
                    `sy` = '$sy'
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
<span>
    Estimated Total
</span>
<table>
    <thead>
        <th>Category</th>
        <th>Est. Amount</th>
    </thead>
    <tbody>
        <?php
            if(isset($_SESSION["syfil"])){
                $sy = $_SESSION["syfil"];
            }else{
                $sy = date("Y") - 1 . " " . date("Y");
            }

            $inc = mysqli_query($conn, "SELECT
                        COALESCE((c.total_f + t.total_tuition) - less, 0) AS total_inc
                        FROM
                        (SELECT COALESCE(SUM(amt), 0) AS total_f FROM budgets WHERE `fund_src` = '1' AND `sy` = '$sy') c,
                        (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy') t,
                        (SELECT COALESCE((SUM(amt) * 0.30), 0) AS less FROM tuition WHERE `sy` = '$sy') t1");
    
            $tinc = mysqli_fetch_assoc($inc);

            $exp = mysqli_query($conn, "SELECT
                        COALESCE(a.total_r, 0) AS `total_r`
                        FROM
                        (SELECT COALESCE(SUM(total), 0) AS total_r FROM receipts WHERE `sy` = '$sy') a");
                        
            $texp = mysqli_fetch_assoc($exp);
            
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
                Income
            </td>
            <td>
                <?= max(0, number_format($tinc["total_inc"])) ?>
            </td>
        </tr>
        <tr>
            <td>
                Expenses
            </td>
            <td>
                <?= max(0, number_format($texp["total_r"])) ?>
            </td>
        </tr>
        <tr>
            <td>
                Balance
            </td>
            <td>
                <?= max(0, number_format($tbal["balance"])) ?>
            </td>
        </tr>
    </tbody>
</table>

<span>
    Est. Income Breakdown
</span>

<table>
    <thead>
        <th>
            Breakdown
        </th>
        <th>
            Amount
        </th>
    </thead>
    <tbody>
        <?php
            $brk = mysqli_query($conn, "SELECT
                        COALESCE(c.total_f + t.total_tuition, 0) AS `init`,
                        t1.less AS `less`
                    FROM
                        (SELECT COALESCE(SUM(amt), 0) AS total_f FROM budgets WHERE `fund_src` = '1' AND `sy` = '$sy') c,
                        (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy') t,
                        (SELECT COALESCE((SUM(amt) * 0.30), 0) AS less FROM tuition WHERE `sy` = '$sy') t1");
    
            $tbrk = mysqli_fetch_assoc($brk);
        ?>

        <tr>
            <td>
                Fund 164
            </td>
            <td>
                <?= max(0, number_format($tbrk["init"])) ?>
            </td>
        </tr>
        <tr>
            <td>
                Less 30% SUC
            </td>
            <td>
                <?= max(0, number_format($tbrk["less"])) ?>
            </td>
        </tr>
    </tbody>
</table>