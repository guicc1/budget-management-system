<?php
    include("partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . " " . date("Y");
    }

    $sel1 = mysqli_query($conn, "SELECT
    COALESCE(a.total_r, 0) AS `total_r`
    FROM
    (SELECT COALESCE(SUM(total), 0) AS total_r FROM receipts WHERE `sy` = '$sy' AND `status` = '0') a");
    
    $row1 = mysqli_fetch_assoc($sel1);
    
    echo "₱" . number_format($row1["total_r"], 2);
?>