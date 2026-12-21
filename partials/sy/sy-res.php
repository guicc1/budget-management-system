<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_POST["sy"])){
        $sy = $_POST["sy"];

        if(!empty($sy)){

            $sel = mysqli_query($conn, "SELECT `sy` FROM `sy` WHERE `sy` = '$sy' AND `status` = '0'");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "This school year is already existing and ready to use"]);
                exit;
            }

            $ins = mysqli_query($conn, "INSERT INTO `sy` (`sy`) VALUES ('$sy')");

            if($ins){
                echo json_encode(["r" => "New school year $sy is added"]);
                exit;
            }else{
                echo json_encode(["r" => "Adding $sy failed"]);
                exit;
            }
        }else{
            echo json_encode(["r" => "An error has occured. Please try again."]);
            exit;
        }
    }

    if(isset($_POST["delsy"])){
        $id = $_POST["delsy"]["id"];
        $sy = $_POST["delsy"]["sy"];

        if(!empty($sy)){
            $ins = mysqli_query($conn, "DELETE FROM `sy` WHERE `id` = '$id'");

            if($ins){
                mysqli_query($conn, "UPDATE `budgets` SET `status` = '1' WHERE `sy` = '$sy'");
                mysqli_query($conn, "UPDATE `receipts` SET `status` = '1' WHERE `sy` = '$sy'");
                mysqli_query($conn, "UPDATE `tuition` SET `status` = '1' WHERE `sy` = '$sy'");

                echo json_encode(["r" => "$sy and some data has been archived successfully."]);
                exit;
            }else{
                echo json_encode(["r" => "Adding $sy failed"]);
                exit;
            }
        }else{
            echo json_encode(["r" => "An error has occured. Please try again."]);
            exit;
        }
    }
?>