<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_SESSION["level"])){
        if($_SESSION["level"] !== "1"){
            return;
        }else{
            if(isset($_POST["dets"])){
                if(!empty($_POST["dets"])){
                    $id = $_POST["dets"];

                    $sel = mysqli_query($conn, "SELECT *, b.class AS `bcls`, c.src AS `fsrc`, 
                                                d.class AS `xcls` 
                                                FROM `reqs` a
                                                INNER JOIN `bgt_class` b ON a.bgt = b.id
                                                INNER JOIN `fund_src` c ON a.fund_src = c.id
                                                INNER JOIN `xpn_class` d ON a.xpn = d.id
                                                WHERE a.id = '$id'");

                    if(mysqli_num_rows($sel) > 0){
                        $row = mysqli_fetch_assoc($sel);

                        $status = $row["status"];

                        if($status === "1"){
                            $stat = "Approved";
                        }else if($status === "2"){
                            $stat = "Denied";
                        }else if($status === "0" || $status === "3"){
                            $stat = "Pending";
                        }
                
                        ?>
                            <span>
                                <p>Requester : </p>
                                <p><?=$row["user"] . " (" . $stat . ")"?></p>
                            </span>
                            <span>
                                <p>Request Date : </p>
                                <p><?=$row["req_date"]?></p>
                            </span>
                            <span>
                                <p>Acquisition Date : </p>
                                <p><?=$row["acq_date"]?></p>
                            </span>
                            <span>
                                <p>Department : </p>
                                <p><?=$row["office"]?></p>
                            </span>
                            <span>
                                <p>Source of Fund : </p>
                                <p><?=$row["fsrc"]?></p>
                            </span>
                            <span>
                                <p>Expense Class : </p>
                                <p><?=$row["xcls"]?></p>
                            </span>
                            <span>
                                <p>Budget Class : </p>
                                <p><?=$row["bcls"]?></p>
                            </span>
                            <span>
                                <p>Amount : </p>
                                <p><?=number_format($row["amt"], 2)?></p>
                            </span>
                            <span>
                                <p>Details : </p>
                                <p><?=$row["details"]?></p>
                            </span>
                            <span id="ext">
                                <button>
                                    Close
                                </button>
                            </span>
                        <?php
                    }
                }else{
                    ?>
                        <span id="no">Nothing to display here</span>
                    <?php
                }
            }else{
                ?>
                    <span id="no">Select an item on the table to view details</span>
                    <span>
                        <p>Requester : </p>
                        <p></p>
                    </span>
                    <span>
                        <p>Request Date : </p>
                        <p></p>
                    </span>
                    <span>
                        <p>Acquisition Date : </p>
                        <p></p>
                    </span>
                    <span>
                        <p>Department : </p>
                        <p></p>
                    </span>
                    <span>
                        <p>Source of Fund : </p>
                        <p></p>
                    </span>
                    <span>
                        <p>Expense Class : </p>
                        <p></p>
                    </span>
                    <span>
                        <p>Budget Class : </p>
                        <p></p>
                    </span>
                    <span>
                        <p>Amount : </p>
                        <p></p>
                    </span>
                    <span>
                        <p>Details : </p>
                        <p></p>
                    </span>
                    <span id="ext">
                        <button>
                            Close
                        </button>
                    </span>
                <?php
            }
        }
    }

    
?>

