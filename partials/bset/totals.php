<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . "-" . date("Y");
    }
    
    $selt = mysqli_query($conn, "SELECT
                        c.total_f AS `init`,
                        t.total_tuition AS `tuition`
                    FROM
                        (SELECT COALESCE(SUM(`amt`), 0) AS total_f FROM budgets WHERE `fund_src` = '1' AND `sy` = '$sy' AND `status` = '0') c,
                        (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy' AND `status` = '0') t");
    
    $rowt = mysqli_fetch_assoc($selt);
?>
<div data-pop="totals">
    <sub>
        <?=
            "<b> Fund 164 </b> : ₱" . number_format(max(0, $rowt["init"]), 2);
        ?>
    </sub>
    <sub>
        <?=
            "<b> Net Tuition </b> : ₱" . number_format(max(0, $rowt["tuition"]), 2);
        ?>
    </sub>
    <sub>
        Hide
    </sub>
</div>
<div data-tot-head>
    <span>
        Fund Source Totals
    </span>
    <img src="assets/info.png" title="Click to view breakdown">
</div>
<div data-tot-cont>
    <div data-tot-thead>
        <div data-tot-tr>
            <div data-tot-th>Source</div>
            <div data-tot-th>Total</div>
        </div>
    </div>

    <div data-tot-tbody>
        <?php

            $sel = "SELECT *,
                        a.fund_src,
                        SUM(a.amt) AS budget_total,
                        CASE 
                            WHEN a.fund_src = 1 
                            THEN SUM(a.amt) + COALESCE((SELECT (SUM(`amt`) - (SUM(`amt`) * 0.3) - (SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1) FROM `tuition` WHERE `sy` = '$sy' AND `status` = '0'), 0)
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
                    AND 
                    `status` = '0'
                    GROUP BY a.fund_src";

            $q = mysqli_query($conn, $sel);

            if($q && mysqli_num_rows($q) > 0){
                while($r = mysqli_fetch_assoc($q)){
        ?>
            <div data-tot-tr>
                <div data-tot-td><?=$r['src']?></div>
                <div data-tot-td><?=number_format($r['total'], 2)?></div>
            </div>
        <?php
                }
            }else{
                ?>
                    <div data-tot-tr>
                        <div data-tot-td style="grid-column: 1/-1;">No data</div>
                    </div>
                <?php
            }
        ?>
    </div>
</div>

