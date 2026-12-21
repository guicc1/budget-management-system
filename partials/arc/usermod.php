<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_POST["view"])){
        if($_POST["view"] !== "" || !empty($_POST["view"])){
            $id = $_POST["view"];

            $sel = mysqli_query($conn, "SELECT
                                a.*,
                                a.id AS pid,
                                COALESCE(b.dept, 'Unassigned') AS `dep`
                                FROM `users` a
                                LEFT JOIN `depts` b ON a.dept = b.id
                                WHERE a.id = '$id'");

            if($sel && mysqli_num_rows($sel) > 0){
                $r = mysqli_fetch_assoc($sel);

                $full = ucfirst($r["last"] . ", " . $r["first"] . " " . substr($r["mid"], 0, 1) . ".");

                if($r["level"] === "1"){
                    $level = "Administrator";
                }else{
                    $level = "User";
                }

                if($r["status"] === "1"){
                    $stat = "Active";
                }else{
                    $stat = "Archived";
                }

                ?>
                    <div data-u-cont>
                        <p>
                            User Details
                        </p>
                        <p>
                            <span>
                                Username:
                            </span>
                            <span>
                                <?=$r["user"]?>
                            </span>
                        </p>
                        <p>
                            <span>
                                Fullname:
                            </span>
                            <span>
                                <?=$full?>
                            </span>
                        </p>
                        <p>
                            <span>
                                Department:
                            </span>
                            <span>
                                <?=$r["dep"]?>
                            </span>
                        </p>
                        <p>
                            <span>
                                Status:
                            </span>
                            <span>
                                <?=$stat?>
                            </span>
                        </p>
                        <p>
                            <button>
                                Close
                            </button>
                        </p>
                    </div>
                
                <?php
            }else{
                ?>
                    <div data-u-cont>
                        <p>
                            The user you're trying to view might be removed or an error occured. <br/>
                            Please contact administrator or technical support.
                        </p>
                        <p>
                            <button>
                                Close
                            </button>
                        </p>
                    </div>
                
                <?php
            }
        }
    }
?>