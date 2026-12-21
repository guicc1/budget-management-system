<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $sy = (int)date('Y');

    $gaa = mysqli_query($conn, "SELECT
                COALESCE(b.total_budgets + t.total_tuition, 0) AS total_gaa
            FROM
                (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `status` = '0'
                    AND CAST(SUBSTRING_INDEX(sy,'-',1) AS UNSIGNED) <= $sy
                    AND CAST(SUBSTRING_INDEX(sy,'-',-1) AS UNSIGNED) >= $sy
                    ) b,
                (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `status` = '0'
                    AND CAST(SUBSTRING_INDEX(sy,'-',1) AS UNSIGNED) <= $sy
                    AND CAST(SUBSTRING_INDEX(sy,'-',-1) AS UNSIGNED) >= $sy
                    ) t");
    
    $row1 = mysqli_fetch_assoc($gaa);

    $bal = mysqli_query($conn, "SELECT
                COALESCE(((b.total_budgets + t.total_tuition) - r.total_receipt) - r1.reqs_tots, (b.total_budgets + t.total_tuition)) AS balance
            FROM
                (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets WHERE `status` = '0'
                    AND CAST(SUBSTRING_INDEX(sy,'-',1) AS UNSIGNED) <= $sy
                    AND CAST(SUBSTRING_INDEX(sy,'-',-1) AS UNSIGNED) >= $sy
                    ) b,
                (SELECT COALESCE(SUM(total), 0) AS total_receipt FROM receipts WHERE `status` = '0'
                    AND CAST(SUBSTRING_INDEX(sy,'-',1) AS UNSIGNED) <= $sy
                    AND CAST(SUBSTRING_INDEX(sy,'-',-1) AS UNSIGNED) >= $sy
                    ) r,
                (SELECT COALESCE(SUM(amt), 0) AS reqs_tots FROM reqs WHERE `status` IN ('1')
                    AND `sy` = $sy
                    ) r1,
                (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition WHERE `status` = '0'
                    AND CAST(SUBSTRING_INDEX(sy,'-',1) AS UNSIGNED) <= $sy
                    AND CAST(SUBSTRING_INDEX(sy,'-',-1) AS UNSIGNED) >= $sy
                    ) t");
    
    $row2 = mysqli_fetch_assoc($bal);

    $balance = $row2["balance"];
    $gaa = $row1["total_gaa"];

    if(isset($_SESSION["logid"])){
        $id = $_SESSION["logid"];

        $sel = mysqli_query($conn, "SELECT *, b.dept AS `dep` FROM `users` a
                                    INNER JOIN `depts` b
                                    ON a.dept = b.id
                                    WHERE `user` = '$id'");

        $c = mysqli_fetch_assoc($sel);

        $office = $c["dep"];
        $user = $c["user"];
    }

    if(isset($_POST["app"])){
        if(!empty($_POST["app"])){
            $id = $_POST["app"];
            $now = date("Y-m-d H:i:s");

            $sel = mysqli_query($conn, "SELECT `amt` FROM `reqs` WHERE `id` = '$id'");

            if(mysqli_num_rows($sel) > 0){
                $row = mysqli_fetch_assoc($sel);

                $total = $row["amt"];

                if($total > $balance){
                    echo json_encode(["r" => "The available balance is insufficient to approve this request", "a" => false]);
                    exit;
                }
            }

            $upd = "UPDATE `reqs` SET `sy` = '$sy', `status` = '1', acq_date = '$now' WHERE `id` = '$id'";
            $res = mysqli_query($conn, $upd);

            if($res){
                echo json_encode(["r" => "Request has been approved.", "a" => true]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured"]);
                exit;
            }
        }
    }

    if(isset($_POST["del"])){
        if(!empty($_POST["del"])){
            $id = $_POST["del"];
            $now = date("Y-m-d H:i:s");

            $upd = "UPDATE `reqs` SET `status` = '2', acq_date = '$now' WHERE `id` = '$id'";
            $res = mysqli_query($conn, $upd);

            if($res){
                echo json_encode(["r" => "Request has been declined."]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured"]);
                exit;
            }
        }
    }

    if(isset($_POST["udel"])){
        if(!empty($_POST["udel"])){
            $id = $_POST["udel"];

            $upd = "DELETE FROM `reqs` WHERE `id` = '$id'";
            $res = mysqli_query($conn, $upd);

            if($res){
                echo json_encode(["r" => "Request has been removed."]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured"]);
                exit;
            }
        }
    }

    if(isset($_POST["new"])){
        if(!empty($_POST["new"])){
            $form = json_decode($_POST["new"], true);

            $date = date("Y-m-d H:i:s");
            $office = $office;
            $fsrc = $form["fsrc"];
            $bcls = $form["bcls"];
            $xcls = $form["xcls"];
            $amt = floatval(str_replace(",", "", $form["amt"]));
            $det = $form["detail"];

            if($amt > $balance){
                echo json_encode(["r" => "The available balance is insufficient to submit this request.", "a" => false]);
                exit;
            }

            $ins = mysqli_query($conn, "INSERT INTO `reqs`(`user`, `fund_src`, `xpn`, `bgt`, `amt`, `req_date`, `office`, `details`, `sy`) VALUES ('$user', '$fsrc','$xcls','$bcls','$amt','$date','$office','$det', '$sy')");

            if($ins){
                echo json_encode(["r" => "A new request has been posted."]);
                exit;
            }
        }
    }

    if(isset($_POST["save"], $_POST["uid"])){
        if(!empty($_POST["save"]) && !empty($_POST["uid"])){
            $id = $_POST["uid"];
            $form = json_decode($_POST["save"], true);

            $date = date("Y-m-d H:i:s");
            $office = $office;
            $fsrc = $form["fsrc"];
            $bcls = $form["bcls"];
            $xcls = $form["xcls"];
            $amt = floatval(str_replace(",", "", $form["amt"]));
            $det = $form["detail"];

            if($amt > $balance){
                echo json_encode(["r" => "The available balance is insufficient to submit this request.", "a" => false]);
                exit;
            }

            $ins = mysqli_query($conn, "UPDATE `reqs` SET `sy` = '$sy', `fund_src`='$fsrc',`xpn`='$xcls',`bgt`='$bcls',`amt`='$amt',`req_date`='$date',`details`='$det' WHERE `id` = '$id'");

            if($ins){
                echo json_encode(["r" => "A request has been updated."]);
                exit;
            }else{
                echo json_encode(["r" => "An error occured. Contact your administrator for assistance,"]);
                exit;
            }
        }
    }
?>