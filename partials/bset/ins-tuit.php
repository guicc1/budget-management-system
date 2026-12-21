<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    date_default_timezone_set("Asia/Manila");
    $date = date("Y-m-d H:i:s");

    if(isset($_POST["data"])){
        if(!empty($_POST["data"])){

            $tuition = json_decode($_POST["data"], true);

            $a = $tuition["sem"];
            $b = floatval(str_replace(",", "", $tuition["amt"]));
            $c = $tuition["sy"];

            $sel = "SELECT *, b.sem AS `curr` FROM `tuition` a
                    INNER JOIN `sem` b ON b.id = a.sem
                    WHERE a.sem = '$a' AND a.sy = '$c' AND `status` = '0'";

            $res = mysqli_query($conn, $sel);

            if($res){
                if(mysqli_num_rows($res) >= 1){
                    $row = mysqli_fetch_assoc($res);

                    $sem = $row["curr"];
                    $amt = $row["amt"];
                    $sy = $row["sy"];

                    echo json_encode(["c" => 1, "d" => "$sem", "r" => "The tuition fee for $sy - $sem already exists. Do you want to add or overwrite?"]);
                    exit;
                }else{
                    $ins = "INSERT INTO `tuition` (`sem`, `amt`, `sy`) VALUES ('$a', '$b', '$c')";
                    $q = mysqli_query($conn, $ins);

                    if($q){
                        echo json_encode(["c" => 0, "r" => "Tuition fee has been added."]);
                        exit;
                    }else{
                        echo json_encode(["r" => "An error occured. Contact techinical support immediately."]);
                        exit;
                    }
                }
            }
        }
    }

    if(isset($_POST["c"], $_POST["new"])){
        if(!empty($_POST["c"]) && !empty($_POST["new"])){
            $c = intval($_POST["c"]);
            $new = json_decode($_POST["new"], true);

            $sem = $new["sem"];
            $sy = $new["sy"];
            $amt = floatval(str_replace(",", "", $new["amt"]));

            if($c === 1){
                $upd = "UPDATE `tuition` SET `amt` = '$amt', `added` = '$date' WHERE `sem` = '$sem' AND `sy` = '$sy'";
                $q = mysqli_query($conn, $upd);

                if($q){
                    $sel = mysqli_query($conn, "SELECT *, b.sem AS `curr` FROM `tuition` a
                    INNER JOIN `sem` b ON b.id = a.sem
                    WHERE a.sem = '$sem' AND a.sy = '$sy' AND `status` = '0'");
                    $row = mysqli_fetch_assoc($sel);

                    $s = $row["sem"];
                    $sy = $row["sy"];

                    echo json_encode(["r" => "A new tuition fee for $sy - $s has been posted."]);
                    exit;
                }else{
                    echo json_encode(["r" => "An error occured. Please contact techincal support."]);
                    exit;
                }
            }else{
                $upd = "UPDATE `tuition` SET `amt` = `amt` + '$amt', `added` = '$date'  WHERE `sem` = '$sem' AND `sy` = '$sy'";
                $q = mysqli_query($conn, $upd);

                if($q){
                    $sel = mysqli_query($conn, "SELECT *, b.sem AS `curr` FROM `tuition` a
                    INNER JOIN `sem` b ON b.id = a.sem
                    WHERE a.sem = '$sem' AND a.sy = '$sy' AND `status` = '0'");
                    $row = mysqli_fetch_assoc($sel);

                    $s = $row["sem"];
                    $sy = $row["sy"];

                    echo json_encode(["r" => "A new tuition fee for $sy - $s has been posted."]);
                    exit;
                }else{
                    echo json_encode(["r" => "An error occured. Please contact techincal support."]);
                    exit;
                }
            }
        }
    }

    if(isset($_POST["del"])){
        if(!empty($_POST["del"])){
            $id = json_decode($_POST["del"], true);

            $del = "UPDATE `tuition` SET `status` = '1' WHERE `id` = '$id'";
            $res = mysqli_query($conn, $del);

            if($res){
                echo json_encode(["r" => "Tuition record has been archived successfully."]);
                exit;
            }else{
                echo json_encode(["r" => "An error occured. Contact technical support immediately."]);
                exit;
            }
        }
    }
?>