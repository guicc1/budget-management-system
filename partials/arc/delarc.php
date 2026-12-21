<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    if(isset($_POST["delbud"])){
        $id = $_POST["delbud"]["id"];
        $fsrc = $_POST["delbud"]["fsrc"];
        $sy = $_POST["delbud"]["sy"];

        $del = mysqli_query($conn, "DELETE FROM `budgets` WHERE `income_src` = '$id' AND `fund_src` = '$fsrc' AND `sy` = '$sy' AND `status` = '1'");

        if($del){
            echo json_encode(["r" => "Budget archive data has been removed permanently."]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["deltuit"])){
        $id = $_POST["deltuit"];

        $del = mysqli_query($conn, "DELETE FROM `tuition` WHERE `id` = '$id' AND `status` = '1'");

        if($del){
            echo json_encode(["r" => "Tuition archive data has been removed permanently."]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["delrec"])){
        $id = $_POST["delrec"];

        $del = mysqli_query($conn, "DELETE FROM `receipts` WHERE `id` = '$id' AND `status` = '1'");

        if($del){
            echo json_encode(["r" => "Program and expenses archive data has been removed permanently."]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["delreq"])){
        $id = $_POST["delreq"];

        $del = mysqli_query($conn, "DELETE FROM `reqs` WHERE `id` = '$id' AND `status` = '4'");

        if($del){
            echo json_encode(["r" => "Request archive data has been removed permanently."]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["deluser"])){
        $id = $_POST["deluser"];

        $del = mysqli_query($conn, "DELETE FROM `users` WHERE `id` = '$id' AND `status` = '2'");

        if($del){
            echo json_encode(["r" => "Archived user account has been removed"]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["deldep"])){
        $id = $_POST["deldep"];

        $del = mysqli_query($conn, "DELETE FROM `depts` WHERE `id` = '$id' AND `status` = '1'");

        if($del){
            echo json_encode(["r" => "Archived deparment has been removed permanently."]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    // Unarchives

    if(isset($_POST["unbud"])){
        $id = $_POST["unbud"]["id"];
        $fsrc = $_POST["unbud"]["fsrc"];
        $sy = $_POST["unbud"]["sy"];

        $del = mysqli_query($conn, "UPDATE `budgets` SET `status` = '0' WHERE `income_src` = '$id' AND `fund_src` = '$fsrc' AND `sy` = '$sy' AND `status` = '1'");

        if($del){
            echo json_encode(["r" => "Budget archives has been unarchived succesfully!"]);
            exit;
        }else{
            echo json_encode(["r" => "Unarchive failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["untuit"])){
        $id = $_POST["untuit"];

        $del = mysqli_query($conn, "UPDATE `tuition` SET `status` = '0' WHERE `id` = '$id'");

        if($del){
            echo json_encode(["r" => "Tuition archive data has been unarchived successfully!"]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["unrec"])){
        $id = $_POST["unrec"];

        $del = mysqli_query($conn, "UPDATE `receipts` SET `status` = '0' WHERE `id` = '$id'");

        if($del){
            echo json_encode(["r" => "Program and expenses archive data has been unarchived successfully!"]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["unreq"])){
        $id = $_POST["unreq"];

        $del = mysqli_query($conn, "UPDATE `reqs` SET `status` = '1' WHERE `id` = '$id'");

        if($del){
            echo json_encode(["r" => "Request archive data has been unarchived successfully!"]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["unuser"], $_POST["unuser1"])){
        $id = $_POST["unuser"];
        $user = $_POST["unuser1"];

        $sel = mysqli_query($conn, "SELECT * FROM `users` WHERE `user` = '$user' AND `status` IN ('1','0')");

        if(mysqli_num_rows($sel) > 0){
            echo json_encode(["a" => false]);
            exit;
        }

        $del = mysqli_query($conn, "UPDATE `users` SET `status` = '1', `user` = '$user' WHERE `id` = '$id'");

        if($del){
            echo json_encode(["r" => "Account archive data has been unarchived successfully!", "a" => true]);
            exit;
        }else{
            echo json_encode(["r" => "Delete failed. Contact support or administrator."]);
            exit;
        }
    }

    if(isset($_POST["ndept"], $_POST["ndept1"])){

        $id = $_POST["ndept"];
        $dept = trim($_POST["ndept1"]);

        $base = preg_replace('/\d+$/', '', $dept);

        if(preg_match('/(\d+)$/', $dept, $m)){
            $n = (int)$m[1];
        }else{
            $n = 0;
        }

        $candidate = ($n === 0) ? $base : ($base . $n);

        while(true){
            $sel = mysqli_query($conn, "SELECT 1 FROM `depts` WHERE `dept` = '$candidate' AND `status` = '0' LIMIT 1");

            if(mysqli_num_rows($sel) == 0){
                break;
            }

            $n++;
            $candidate = $base . $n;
        }

        if($candidate !== $dept){
            echo json_encode(["a" => false, "suggest" => $candidate]);
            exit;
        }

        $del = mysqli_query($conn, "UPDATE `depts` SET `status` = '0', `dept` = '$dept' WHERE `id` = '$id'");

        if($del){
            echo json_encode(["r" => "Department $dept has been unarchived successfully!", "a" => true]);
            exit;
        }else{
            echo json_encode(["r" => "Unarchive failed. Contact support or administrator.", "a" => false]);
            exit;
        }
    }

    // Delete All Permanently

    if (isset($_POST["delAll"])) {

        if ((int)$_POST["delAll"] === 0) {

            $check = mysqli_query($conn, "
                SELECT 1 FROM budgets  WHERE status = '1'
                UNION
                SELECT 1 FROM tuition  WHERE status = '1'
                UNION
                SELECT 1 FROM receipts WHERE status = '1'
                UNION
                SELECT 1 FROM reqs WHERE status = '4'
                UNION
                SELECT 1 FROM depts WHERE status = '1'
                LIMIT 1
            ");

            if (mysqli_num_rows($check) > 0) {
                echo json_encode(["a" => 1]);
                exit;
            } else {
                echo json_encode(["a" => 0, "r" => "There are no archives to delete here."]);
                exit;
            }
        }

        if ((int)$_POST["delAll"] === 1) {
            $del = mysqli_query($conn, "DELETE FROM budgets WHERE status = '1'");

            if ($del) {
                mysqli_query($conn, "DELETE FROM tuition WHERE status = '1'");
                mysqli_query($conn, "DELETE FROM receipts WHERE status = '1'");
                mysqli_query($conn, "DELETE FROM reqs WHERE status = '4'");
                mysqli_query($conn, "DELETE FROM depts WHERE status = '1'");

                echo json_encode(["a" => 1, "r" => "All archived data has been removed successfully"]);
                exit;
            } else {
                echo json_encode(["a" => 0, "r" => "Delete failed. Contact support or administrator."]);
                exit;
            }
        }
    }
?>