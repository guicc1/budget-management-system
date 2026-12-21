<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    date_default_timezone_set("Asia/Manila");
    $date = date("Y-m-d H:i:s");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . "-" . date("Y");
    }

    if(isset($_POST["data"])){
        if(!empty($_POST["data"])){

            $data = json_decode($_POST["data"], true);

            $fsrc = $data["fundsrc"];
            $inc = $data["srcinc"];
            $sem = $data["sem"];
            $sy = $data["sy"];
            $amt = floatval(str_replace(",", "", $data["amt"]));

            $chk = "SELECT *, b.src AS `source`, c.title AS `title`, d.sem AS `semester` FROM
                    `budgets` a
                    INNER JOIN `fund_src` b ON a.fund_src = b.id
                    INNER JOIN `income_src` c ON a.income_src = c.id
                    INNER JOIN `sem` d ON a.sem = d.id
                    WHERE a.sy = '$sy' AND a.income_src = '$inc' AND a.fund_src = '$fsrc' AND a.sem = '$sem' AND `status` = '0'";

            $res = mysqli_query($conn, $chk);

            if($res){
                if(mysqli_num_rows($res) >= 1){
                    $row = mysqli_fetch_assoc($res);

                    $a = $row["source"];
                    $b = $row["title"];
                    $c = $row["semester"];
                    $d = $row["amt"];

                    echo json_encode(["c" => 1, "d" => $b, "r" => "System detected an existing entry for: <br/> <b> $b: $d </b> under <b> $a - $c </b> <br/><br/> Do you want to add or overwrite?"]);
                    exit;
                }else{
                    $ins = "INSERT INTO `budgets`(`sy`, `fund_src`, `income_src`, `sem`, `amt`) VALUES ('$sy', '$fsrc','$inc','$sem','$amt')";
                    $res = mysqli_query($conn, $ins);

                    if($res){
                        $sel = mysqli_query($conn, "SELECT `title` FROM `income_src` WHERE `id` = '$inc'");
                        $row = mysqli_fetch_assoc($sel);
                        $title = $row["title"];

                        echo json_encode(["c" => 0, "r" => "New budget for $title : $amt"]);
                        exit;
                    }else{
                        echo json_encode(["r" => "Something went wrong. Please try again."]);
                        exit;
                    }
                }
            }
        }
    }

    if(isset($_POST["confirm"], $_POST["new"])){
        if(!empty($_POST["confirm"]) && !empty($_POST["new"])){
            
            $confirm = intval($_POST["confirm"]);
            
            $data = json_decode($_POST["new"], true);

            $fsrc = $data["fundsrc"];
            $inc = $data["srcinc"];
            $sem = $data["sem"];
            $sy = $data["sy"];
            $amt = floatval(str_replace(",", "", $data["amt"]));

            if($confirm === 1){
                $upd = "UPDATE `budgets` SET `amt` = `amt` + '$amt', `added` = '$date' WHERE `sy` = '$sy' AND `income_src` = '$inc' AND `sem` = '$sem' AND `fund_src` = '$fsrc' AND `status` = '0'";
                $res = mysqli_query($conn, $upd);

                if($res){
                    $sel = mysqli_query($conn, 
                        "SELECT *, b.src AS `source`, c.title AS `title`, d.sem AS `semester` FROM
                        `budgets` a
                        INNER JOIN `fund_src` b ON a.fund_src = b.id
                        INNER JOIN `income_src` c ON a.income_src = c.id
                        INNER JOIN `sem` d ON a.sem = d.id WHERE a.income_src = '$inc' AND a.sy = '$sy' AND `status` = '0'");
                    $row = mysqli_fetch_assoc($sel);

                    $a = $row["source"];
                    $b = $row["title"];
                    $c = $row["semester"];
                    $d = $row["amt"];
                    
                    echo json_encode(["r" => "New value for $a in $b - $c"]);
                    exit;
                }

                echo json_encode(["r" => "New value for $amt"]);
                exit;
            }else if($confirm === 2){
                $upd = "UPDATE `budgets` SET `amt` = '$amt', `added` = '$date' WHERE `sy` = '$sy' AND `income_src` = '$inc' AND `sem` = '$sem' AND `fund_src` = '$fsrc' AND `status` = '0'";
                $res = mysqli_query($conn, $upd);

                if($res){
                    $sel = mysqli_query($conn, 
                        "SELECT *, b.src AS `source`, c.title AS `title`, d.sem AS `semester` FROM
                        `budgets` a
                        INNER JOIN `fund_src` b ON a.fund_src = b.id
                        INNER JOIN `income_src` c ON a.income_src = c.id
                        INNER JOIN `sem` d ON a.sem = d.id WHERE a.income_src = '$inc' AND a.sy = '$sy' AND `status` = '0'");
                    $row = mysqli_fetch_assoc($sel);
                    
                    $a = $row["source"];
                    $b = $row["title"];
                    $c = $row["semester"];
                    $d = $row["amt"];
                    
                    echo json_encode(["r" => "New value for $a in $b - $c"]);
                    exit;
                }

                echo json_encode(["r" => "New value for $amt"]);
                exit;
            }
        }
    }

    if(isset($_POST["del"])){
        if(!empty($_POST["del"])){
            $id = json_decode($_POST["del"], true);

            $del = "UPDATE `budgets` SET `status` = '1' WHERE `income_src` = '$id' AND `sy` = '$sy'";
            $res = mysqli_query($conn, $del);

            if($res){
                echo json_encode(["r" => "Budget entry archived successfully."]);
                exit;
            }else{
                echo json_encode(["r" => "An error occured. Contact technical support immediately."]);
                exit;
            }
        }
    }
?>