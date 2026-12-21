<?php
    include(__DIR__ . "/db_conn.php");

    if(isset($_POST["user"], $_POST["pass"])){

        if(!empty($_POST["user"]) && !empty($_POST["pass"])){

            $user = $_POST["user"];
            $pass = $_POST["pass"];

            $login = "SELECT *, b.dept AS `dep` FROM `users` a INNER JOIN `depts` b
                        ON a.dept = b.id
                        WHERE a.user = '$user' AND a.status IN ('0', '1') AND b.status = '0'";
            $res = mysqli_query($conn, $login);

            try {
                if($res){
                    if(mysqli_num_rows($res) > 0){
                        $row = mysqli_fetch_assoc($res);

                        $pass = $row["pass"];
                        $cpass = hash("SHA256", $_POST["pass"]);

                        if($cpass === $pass){
                            $_SESSION["logid"] = $row["user"];
                            $_SESSION["level"] = $row["level"];
                            $_SESSION["dept"] = $row["dep"];

                            echo json_encode(["r" => "Logged-in successfully! Please wait...", "a" => "success"]);
                            exit;
                        }else{
                            echo json_encode(["r" => "You have entered invalid credentials. Try again.", "a" => "failed"]);
                            exit;
                        }
                    }else{
                        echo json_encode(["r" => "Account may not exist or an error occured. Contact administrator or technical support.", "a" => "failed"]);
                        exit;
                    }
                }
            } catch (Exception $e) {
                echo json_encode(["r" => "An error occured, please check console or contact technical support.", "a" => "failed"]);
                exit;
            }
        }
    }
?>