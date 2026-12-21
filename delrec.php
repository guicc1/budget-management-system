<?php
    include(__DIR__ . "/partials/db_conn.php");

    if (isset($_POST["delrec"])){

        $rec = $_POST["delrec"];

        if(!empty($rec)){

            $del = "UPDATE `receipts` SET `status` = '1' WHERE `id` = '$rec'";
            $res = mysqli_query($conn, $del);

            if($res){
                if(mysqli_affected_rows($conn) > 0){
                    echo json_encode(["r" => "Expense record \"$rec\" has been archived."]);
                    exit;
                }
            }

        }
    }

?>