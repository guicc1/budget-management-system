<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_POST["clr"])){
        if($_POST["clr"] !== ""){
            
            $cls = mysqli_query($conn, "UPDATE `reqs`
                                        SET `status` = '3'
                                        WHERE `status` = '0'");

            if($cls){

                if(mysqli_affected_rows($conn) > 0){
                    echo json_encode(["r" => "Requests notification cleared."]);
                    exit;
                }else{
                    echo json_encode(["r" => "No requests to clear."]);
                    exit;
                }
                
            }else{
                echo json_encode(["r" => "Unable to clear or nothing to clear. Contact technical support."]);
                exit;
            }

        }
    }

    if(isset($_POST["arc"])){
        if($_POST["arc"] !== ""){

            $sel = mysqli_query($conn, "SELECT * FROM `reqs` WHERE `status` IN ('1', '2')");

            if($sel){
                if(mysqli_num_rows($sel) > 0){
                    $cls = mysqli_query($conn, "UPDATE `reqs`
                                            SET `status` = '4'
                                            WHERE `status` = '1'");


                    if($cls){
                        mysqli_query($conn, "DELETE FROM `reqs` WHERE `status` = '2'");

                        echo json_encode(["r" => "All approved requests are now archived. Declined are removed."]);
                        exit;
                        
                    }else{
                        echo json_encode(["r" => "Unable to clear or nothing to clear. Contact technical support."]);
                        exit;
                    }
                }else{
                    echo json_encode(["r" => "Nothing to clear here."]);
                    exit;
                }
            }
        }
    }
?>