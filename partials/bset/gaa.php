<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . "-" . date("Y");
    }

    $sel = mysqli_query($conn, "SELECT
                COALESCE(b.total_budgets + t.total_tuition, 0) AS total_gaa
            FROM
                (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `sy` = '$sy' AND `status` = '0') b,
                (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy' AND `status` = '0') t");
    
    $row = mysqli_fetch_assoc($sel);
    
    echo "₱" . number_format(max(0, $row["total_gaa"]), 2);
?>