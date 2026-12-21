<?php
    include(__DIR__ . "/partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . " " . date("Y");
    }

    $gaa = mysqli_query($conn, "SELECT
                COALESCE(b.total_budgets + t.total_tuition, 0) AS total_gaa
            FROM
                (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `sy` = '$sy' AND `status` = '0') b,
                (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy' AND `status` = '0') t");
    
    $row1 = mysqli_fetch_assoc($gaa);

    $bal = mysqli_query($conn, "SELECT
                COALESCE(((b.total_budgets + t.total_tuition) - r.total_receipt) - r1.reqs_tots, (b.total_budgets + t.total_tuition)) AS balance
            FROM
                (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `sy` = '$sy' AND `status` = '0') b,
                (SELECT COALESCE(SUM(total), 0) AS total_receipt FROM receipts WHERE `sy` = '$sy' AND `status` = '0') r,
                (SELECT COALESCE(SUM(amt), 0) AS reqs_tots FROM reqs WHERE `status` IN ('1', '4') 
                    AND CAST(SUBSTRING_INDEX(sy,'-',1) AS UNSIGNED) <= $sy
                    AND CAST(SUBSTRING_INDEX(sy,'-',-1) AS UNSIGNED) >= $sy) r1,
                (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `sy` = '$sy' AND `status` = '0') t");
    
    $row2 = mysqli_fetch_assoc($bal);

    $balance = $row2["balance"];
    $gaa = $row1["total_gaa"];

    if(isset($_POST["forms"]) && !empty($_POST["forms"])){

        $forms = json_decode($_POST["forms"], true);

        $sy = $forms["sy"];
        $fund = $forms["fund"];
        $xpn = $forms["xpn"];
        $sub = $forms["sub"];
        $total = (float) str_replace(',', '', $forms["total"]);
        $bgt = $forms["bgt"];
        $bdown = "";

        if($total > $balance){
            echo json_encode(["r" => "The available balance is insufficient to submit this proposal", "a" => false]);
            exit;
        }

        $insert = "INSERT INTO `receipts`(`sy`, `fund_src`, `xpn_class`, `uacs`, `bgt_class`, `total`, `bdown`) VALUES ('$sy','$fund','$xpn','$sub','$bgt','$total','$bdown')";

        $res = mysqli_query($conn, $insert);

        if($res){
            echo json_encode(["r" => "Budget Proposal created successfully", "a" => true]);
            exit;
        }
    }
?>