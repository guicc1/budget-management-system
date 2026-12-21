<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . "-" . date("Y");
    }

    $sel = mysqli_query($conn, "SELECT
                COALESCE(((b.total_budgets + t.total_tuition) - r.total_receipt) - r1.reqs_tots, (b.total_budgets + t.total_tuition)) AS balance
            FROM
                (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `sy` = '$sy' AND `status` = '0') b,
                (SELECT COALESCE(SUM(total), 0) AS total_receipt FROM receipts WHERE `sy` = '$sy' AND `status` = '0') r,
                (SELECT COALESCE(SUM(amt), 0) AS reqs_tots
                    FROM reqs
                    WHERE status IN ('1')
                    AND sy BETWEEN
                        CAST(SUBSTRING_INDEX('$sy','-',1) AS UNSIGNED)
                        AND
                        CAST(SUBSTRING_INDEX('$sy','-',-1) AS UNSIGNED)
                    ) r1,
                (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy' AND `status` = '0') t");
    
    $row = mysqli_fetch_assoc($sel);
    
    echo "₱" . number_format(max(0, $row["balance"]), 2);
?>