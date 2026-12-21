<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_POST["sel"])){
        $id = $_POST["sel"];

        $sel = mysqli_query($conn, "SELECT *,
                                        CASE
                                        WHEN `a` = '1' THEN '1'
                                        WHEN `b` = '1' THEN '2'
                                        WHEN `c` = '1' THEN '3'
                                        WHEN `d` = '1' THEN '4'
                                        ELSE '0'
                                        END AS `tag`
                                    FROM `sign`
                                    WHERE `id` = '$id'");

        if(mysqli_num_rows($sel)){
            $r = mysqli_fetch_assoc($sel);

            echo json_encode(["r" => 1, "a" => $r["tag"], "b" => $r["name"], "c" => $r["pos"]]);
            exit;
        }else{
            echo json_encode(["r" => "An error occured. Please contact administrator or technical support."]);
            exit;
        }
    }

    if(isset($_POST["add"])){
        $form = json_decode($_POST["add"], true);

        $name = mb_strtoupper(trim($form["name"]), "UTF-8");
        $pos = mb_strtoupper(mb_substr($form["pos"], 0, 1), "UTF-8") . mb_substr($form["pos"], 1, null, "UTF-8");
        $tag  = (int)$form["sign"];

        $a = $b = $c = $d = 0;
        $new = $q = "";

        switch ($tag) {
            case 0: $new = "Unassigned";
                    break;
            case 1: $a = 1; 
                    $new = "Prepared by"; 
                    $q = "a"; 
                    break;
            case 2: $b = 1;
                    $new = "Certified Correct";
                    $q = "b";
                    break;
            case 3: $c = 1; 
                    $new = "Recommending Approval"; 
                    $q = "c";
                    break;
            case 4: $d = 1; 
                    $new = "Approved by"; 
                    $q = "d";
                    break;
        }


        $sel = mysqli_query($conn, "SELECT COUNT(`$q`) AS `c` FROM `sign` WHERE `$q` = '1'");

        if($sel){

            $r = mysqli_fetch_assoc($sel);

            if($r["c"] >= 4){

                echo json_encode(["r" => "Limit of 4 signatories allowed in a label. Remove 1 or re-assign to another label."]);
                exit;

            }else{

                $sel = mysqli_query($conn, "SELECT `name` FROM `sign` WHERE `name` = '$name'");

                if(mysqli_num_rows($sel) > 0){
                    echo json_encode(["r" => "This signatory already exist. Try another name.", "a" => 0]);
                    exit;
                }

                $ins = mysqli_query($conn, "INSERT INTO `sign` (`name`, `pos`, `a`, `b`, `c`, `d`) VALUES ('$name', '$pos', '$a', '$b', '$c', '$d')");

                if($ins){
                    echo json_encode(["r" => $name . " - (" . $new . ")", "a" => 1]);
                    exit;
                }else{
                    echo json_encode(["r" => "Error occured. Please try again.", "a" => 0]);
                    exit;
                }
            }
        }else{
            $sel = mysqli_query($conn, "SELECT `name` FROM `sign` WHERE `name` = '$name'");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "This signatory already exist. Try another name.", "a" => 0]);
                exit;
            }

            $ins = mysqli_query($conn, "INSERT INTO `sign` (`name`, `pos`, `a`, `b`, `c`, `d`) VALUES ('$name', '$pos', '$a', '$b', '$c', '$d')");

            if($ins){
                echo json_encode(["r" => $name . " - (" . $new . ")", "a" => 1]);
                exit;
            }else{
                echo json_encode(["r" => "Error occured. Please try again.", "a" => 0]);
                exit;
            }
        }
    }

    if(isset($_POST["edit"], $_POST["id"])){
        $form = json_decode($_POST["edit"], true);
        $id = $_POST["id"];

        $name = mb_strtoupper(trim($form["name"]), "UTF-8");
        $pos = mb_strtoupper(mb_substr($form["pos"], 0, 1), "UTF-8") . mb_substr($form["pos"], 1, null, "UTF-8");
        $tag  = (int)$form["sign"];

        $a = $b = $c = $d = 0;
        $new = $q = "";

        switch ($tag) {
            case 0: $new = "Unassigned";
                    break;
            case 1: $a = 1; 
                    $new = "Prepared by"; 
                    $q = "a"; 
                    break;
            case 2: $b = 1;
                    $new = "Certified Correct";
                    $q = "b";
                    break;
            case 3: $c = 1; 
                    $new = "Recommending Approval"; 
                    $q = "c";
                    break;
            case 4: $d = 1; 
                    $new = "Approved by"; 
                    $q = "d";
                    break;
        }


        $sel = mysqli_query($conn, "SELECT COUNT(`$q`) AS `c` FROM `sign` WHERE `$q` = '1' AND `id` <> '$id'");

        if($sel){
            
            $r = mysqli_fetch_assoc($sel);

            if($r["c"] >= 4){

                echo json_encode(["r" => "Limit of 4 signatories allowed in a label. Remove 1 or re-assign to another label."]);
                exit;

            }else{

                $sel = mysqli_query($conn, "SELECT `name` FROM `sign` WHERE `name` = '$name' AND `id` <> '$id' LIMIT 1");

                if(mysqli_num_rows($sel) > 0){
                    echo json_encode(["r" => "This signatory already exist. Try another name.", "a" => 0]);
                    exit;
                }

                $upd = mysqli_query($conn, "UPDATE `sign` SET `name` = '$name', `pos` = '$pos', `a` = '$a', `b` = '$b', `c` = '$c', `d` = '$d' WHERE `id` = '$id'");

                if($upd){
                    echo json_encode(["r" => $name . " - (" . $new . ")", "a" => 1]);
                    exit;
                }else{
                    echo json_encode(["r" => "Error occured. Please try again.", "a" => 0]);
                    exit;
                }
            }
        }else{
            $sel = mysqli_query($conn, "SELECT `name` FROM `sign` WHERE `name` = '$name' AND `id` <> '$id' LIMIT 1");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "This signatory already exist. Try another name.", "a" => 0]);
                exit;
            }

            $upd = mysqli_query($conn, "UPDATE `sign` SET `name` = '$name', `pos` = '$pos', `a` = '$a', `b` = '$b', `c` = '$c', `d` = '$d' WHERE `id` = '$id'");

            if($upd){
                echo json_encode(["r" => $name . " - (" . $new . ")", "a" => 1]);
                exit;
            }else{
                echo json_encode(["r" => "Error occured. Please try again.", "a" => 0]);
                exit;
            }
        }
    }

    if(isset($_POST["del"])){
        $id = $_POST["del"];

        $del = mysqli_query($conn, "DELETE FROM `sign` WHERE `id` = $id");

        if($del){
            echo json_encode(["r" => "Signatory deleted successfully."]);
            exit;
        }else{
            echo json_encode(["r" => "Error in removing this signatory. Please refresh the page."]);
            exit;
        }
    }
?>