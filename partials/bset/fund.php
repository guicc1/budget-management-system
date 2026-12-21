<?php
    include(__DIR__ . "/../../partials/db_conn.php");
    
    // ADD

    if(isset($_POST["forms1"])){
        if(!empty($_POST["forms1"])){
            $form = json_decode($_POST["forms1"], true);

            $fsrc = $form["fsrc"];

            $sel = mysqli_query($conn, "SELECT * FROM `fund_src` WHERE `src` = '$fsrc'");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "This fund source name is already existing and ready to use.", "a" => false]);
                exit;
            }

            $insert = "INSERT INTO `fund_src` (`src`) VALUES ('$fsrc')";
            $res = mysqli_query($conn, $insert);

            if($res){
                echo json_encode(["r" => "New Source Name: " . $form["fsrc"]]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please try again."]);
                exit;
            }

        }
    }

    if(isset($_POST["forms2"])){
        if(!empty($_POST["forms2"])){
            $form = json_decode($_POST["forms2"], true);

            $src = $form["addsrc"];
            $inc = $form["incsrc"];
            $desc = $form["desc"];

            if(empty($inc) || $inc === ""){
                echo json_encode(["r" => "Source of income name cannot be empty."]);
                return;
            }

            $sel = mysqli_query($conn, "SELECT * FROM `income_src` WHERE `fund_src` = '$src' AND `title` = '$inc'");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "A same source of income name exists under selected fund source and ready to use.", "a" => false]);
                exit;
            }

            $insert = "INSERT INTO `income_src` (`fund_src`, `title`, `descr`) VALUES ('$src', '$inc', '$desc')";
            $res = mysqli_query($conn, $insert);

            if($res){
                echo json_encode(["r" => "New Source of Income: " . $form["incsrc"]]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please try again."]);
                exit;
            }

        }
    }

    if(isset($_POST["forms3"])){
        if(!empty($_POST["forms3"])){
            $form = json_decode($_POST["forms3"], true);

            $sem = $form["sem"];

            if(empty($sem)){
                echo json_encode(["r" => "Semester name cannot be empty."]);
                return;
            }

            $insert = "INSERT INTO `sem` (`sem`) VALUES ('$sem')";
            $res = mysqli_query($conn, $insert);

            if($res){
                echo json_encode(["r" => "New Semester: " . $form["sem"]]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please try again."]);
                exit;
            }

        }
    }

    // DELETE

    if(isset($_POST["fundid"])){
        if(!empty($_POST["fundid"])){
            $id = json_decode($_POST["fundid"], true);

            $del = "DELETE a, b, c
                    FROM `fund_src` a
                    LEFT JOIN `income_src` b ON a.id = b.fund_src
                    LEFT JOIN `receipts` c ON a.id = c.fund_src
                    WHERE a.id = '$id'";

            $res = mysqli_query($conn, $del);

            if($res){
                echo json_encode(["r" => "Fund Source has been removed."]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please contact technical support."]);
                exit;
            }
        }
    }

    if(isset($_POST["incid"])){
        if(!empty($_POST["incid"])){
            $id = json_decode($_POST["incid"], true);

            $del = "DELETE a, b
                    FROM income_src b
                    LEFT JOIN budgets a ON b.id = a.income_src
                    WHERE b.id = '$id'";

            $res = mysqli_query($conn, $del);

            if($res){
                echo json_encode(["r" => "Income Source has been removed."]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please contact technical support."]);
                exit;
            }
        }
    }

    if(isset($_POST["semid"])){
        if(!empty($_POST["semid"])){
            $id = json_decode($_POST["semid"], true);

            $del = "DELETE FROM `sem` WHERE `id` = '$id'";

            $res = mysqli_query($conn, $del);

            if($res){
                echo json_encode(["r" => "Semester has been removed."]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please contact technical support."]);
                exit;
            }
        }
    }

    // EDIT

    if(isset($_POST["upfund"])){
        if(!empty($_POST["upfund"])){
            $data = json_decode($_POST["upfund"], true);

            $id = $data["id"];
            $fsrc = $data["fsrc"];

            $sel = mysqli_query($conn, "SELECT * FROM `fund_src` WHERE `src` = '$fsrc' AND `id` != '$id'");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "A same source name already exist. Please try another one or click cancel.", "a" => false]);
                exit;
            }

            $sel = mysqli_query($conn, "SELECT * FROM `fund_src` WHERE `src` = '$fsrc' AND `id` = '$id'");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "No change made here. Click cancel to clear selection.", "a" => false]);
                exit;
            }

            $update = "UPDATE `fund_src` SET `src` = '$fsrc' WHERE `id` = '$id'";
            $res = mysqli_query($conn, $update);

            if($res){
                echo json_encode(["r" => "Fund Source Details Updated."]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please contact technical support"]);
                exit;
            }
        }
    }

    if(isset($_POST["upinc"])){
        if(!empty($_POST["upinc"])){
            $data = json_decode($_POST["upinc"], true);

            $id = $data["id"];
            $form = $data["data"];

            $fsrc = $form["addsrc"];
            $title = $form["incsrc"];
            $desc = $form["desc"];

            $sel = mysqli_query($conn, "SELECT * FROM `income_src` WHERE `fund_src` = '$fsrc' AND `title` = '$title' AND `id` != '$id'");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "A same source of income already exist. Please try another one or click cancel.", "a" => false]);
                exit;
            }

            $sel = mysqli_query($conn, "SELECT * FROM `income_src` WHERE `fund_src` = '$fsrc' AND `title` = '$title' AND `id` = '$id'");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "No change made here. Click cancel to clear selection.", "a" => false]);
                exit;
            }

            $update = "UPDATE `income_src` SET `fund_src` = '$fsrc', `title` = '$title', `descr` = '$desc' WHERE `id` = '$id'";
            $res = mysqli_query($conn, $update);

            if($res){
                echo json_encode(["r" => "Income Source Details Updated."]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please contact technical support"]);
                exit;
            }
        }
    }

    if(isset($_POST["upsem"])){
        if(!empty($_POST["upsem"])){
            $data = json_decode($_POST["upsem"], true);

            $id = $data["id"];
            $form = $data["data"];

            $sem = $form["sem"];

            $update = "UPDATE `sem` SET `sem` = '$sem' WHERE `id` = '$id'";
            $res = mysqli_query($conn, $update);

            if($res){
                echo json_encode(["r" => "Income Source Details Updated."]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please contact technical support"]);
                exit;
            }
        }
    }
?>