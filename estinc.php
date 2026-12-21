<?php
    include("partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . " " . date("Y");
    }

    $sel = mysqli_query($conn, "SELECT
                        COALESCE((c.total_f + t.total_tuition) - less, 0) AS total_inc,
                        COALESCE(c.total_f + t.total_tuition, 0) AS `init`,
                        t1.less AS `less`
                    FROM
                        (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `sy` = '$sy' AND `status` = '0') b,
                        (SELECT COALESCE(SUM(amt), 0) AS total_f FROM budgets WHERE `fund_src` = '1' AND `sy` = '$sy' AND `status` = '0') c,
                        (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy' AND `status` = '0') t,
                        (SELECT COALESCE((SUM(amt) * 0.30), 0) AS less FROM tuition WHERE `sy` = '$sy' AND `status` = '0') t1");
    
    $row = mysqli_fetch_assoc($sel);
    
    echo "₱" . number_format(max(0, $row["total_inc"]), 2);
?>