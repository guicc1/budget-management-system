<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    
    if(isset($_SESSION["logid"])){
        $id = $_SESSION["logid"];

        $sel = mysqli_query($conn, "SELECT *, b.dept AS `dep` FROM `users` a
                            INNER JOIN `depts` b
                            ON a.dept = b.id
                            WHERE `user` = '$id'");

        $c = mysqli_fetch_assoc($sel);
    }

    if(isset($_POST["dets"])){
        if(!empty($_POST["dets"])){

            $id = $_POST["dets"];

            $sel = mysqli_query($conn, "SELECT * FROM `reqs` WHERE id = '$id'");

            if(mysqli_num_rows($sel) > 0){

                $row = mysqli_fetch_assoc($sel);

                $status = $row["status"];
                $fsrc = $row["fund_src"];
                $xcls = $row["xpn"];
                $bcls = $row["bgt"];

                if($status === "1"){
                    $stat = "Approved";
                }else if($status === "2"){
                    $stat = "Denied";
                }else if($status === "0"){
                    $stat = "Pending";
                }
        
                ?>
                    <span>
                        <p>Status: </p>
                        <p><?=$stat?></p>
                    </span>
                    <span>
                        <p>Date Request:</p>
                        <p><?=$row["req_date"]?></p>
                    </span>
                    <span>
                        <p>Acquisition Date:</p>
                        <p><?= !empty($row["acq_date"]) ? $row["acq_date"] : '---' ?></p>
                    </span>
                    <span>
                        <p>Department: </p>
                        <p><?=$c["dep"]?></p>
                    </span>
                    <span>
                        <p>Source of Fund: </p>
                        <p>
                            <select name="fsrc" id="fsrc">
                                <option value="0" selected disabled>Fund Source Option</option>

                                <?php
                                $sel_src = "SELECT * FROM `fund_src`";
                                $res = mysqli_query($conn, $sel_src);

                                if ($res) {
                                    while ($srcrow = mysqli_fetch_assoc($res)) {

                                        $selected = ($srcrow["id"] == $fsrc) ? 'selected' : '';

                                        ?>
                                            <option value="<?= $srcrow["id"]; ?>" <?=$selected;?>>
                                                <?= htmlspecialchars($srcrow["src"]); ?>
                                            </option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                        </p>
                    </span>
                    <span>
                        <p>Expense Class: </p>
                        <p>
                            <select name="xcls" id="xcls">
                                <option value="0" selected disabled>Expense Class Option</option>
                                <?php
                                    $sel_src = "SELECT * FROM `xpn_class`";
                                    $res = mysqli_query($conn, $sel_src);

                                    if($res){
                                        while($srcrow = mysqli_fetch_assoc($res)){

                                            $selected = ($srcrow["id"] == $xcls) ? 'selected' : '';

                                            ?>
                                                <option value="<?= $srcrow["id"];?>" <?=$selected;?>>
                                                    <?= $srcrow["class"];?>
                                                </option>
                                            <?php
                                        }
                                    }
                                ?>
                            </select>
                        </p>
                    </span>
                    <span>
                        <p>Budget Class: </p>
                        <p>
                            <select name="bcls" id="bcls">
                                <option value="0" selected disabled>Budget Class Option</option>
                                <?php
                                    $sel_src = "SELECT * FROM `bgt_class`";
                                    $res = mysqli_query($conn, $sel_src);

                                    if($res){
                                        while($srcrow = mysqli_fetch_assoc($res)){

                                            $selected = ($srcrow["id"] == $xcls) ? 'selected' : '';

                                            ?>
                                                <option value="<?= $srcrow["id"];?>" <?=$selected;?>>
                                                    <?= $srcrow["class"];?>
                                                </option>
                                            <?php
                                        }
                                    }
                                ?>
                            </select>
                        </p>
                    </span>
                    <span>
                        <p>Amount: </p>
                        <p><input type="text" name="amt" id="amt" placeholder="0.00" value="<?=number_format($row["amt"], 2)?>" required></p>
                    </span>
                    <span>
                        <p>Details: </p>
                        <p>
                            <textarea name="detail" id="detail" placeholder="Enter some request details here... (optional)"><?=$row["details"]?></textarea>
                        </p>
                    </span>
                    <span id="frmcls1">
                        <p>
                            <button data-clsnew1>
                                Close
                            </button>
                        </p>
                    </span>
                    <span>
                        <p>
                            <button data-canc>
                                Cancel
                            </button>
                        </p>
                        <p>
                            <button>
                                Submit
                            </button>
                        </p>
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
            <span>
                <p>Request Date:</p>
                <p><?=date("Y-m-d H:i A")?></p>
            </span>
            <span>
                <p>Department: </p>
                <p><?=$c["dep"]?></p>
            </span>
            <span>
                <p>Source of Fund: </p>
                <p>
                    <select name="fsrc" id="fsrc">
                    <option value="0" disabled selected>Fund Source Option</option>
                    <?php
                        $sel_src = "SELECT * FROM `fund_src`";
                        $res = mysqli_query($conn, $sel_src);

                        if($res){
                            while($srcrow = mysqli_fetch_assoc($res)){
                                ?>
                                    <option value="<?= $srcrow["id"];?>">
                                        <?= $srcrow["src"];?>
                                    </option>
                                <?php
                            }
                        }
                    ?>
                </select>
                </p>
            </span>
            <span>
                <p>Expense Class: </p>
                <p>
                    <select name="xcls" id="xcls">
                        <option value="0" disabled selected>Expense Class Option</option>
                        <?php
                            $sel_src = "SELECT * FROM `xpn_class`";
                            $res = mysqli_query($conn, $sel_src);

                            if($res){
                                while($srcrow = mysqli_fetch_assoc($res)){
                                    ?>
                                        <option value="<?= $srcrow["id"];?>">
                                            <?= $srcrow["class"];?>
                                        </option>
                                    <?php
                                }
                            }
                        ?>
                    </select>
                </p>
            </span>
            <span>
                <p>Budget Class: </p>
                <p>
                    <select name="bcls" id="bcls">
                        <option value="0" disabled selected>Budget Class Option</option>
                        <?php
                            $sel_src = "SELECT * FROM `bgt_class`";
                            $res = mysqli_query($conn, $sel_src);

                            if($res){
                                while($srcrow = mysqli_fetch_assoc($res)){
                                    ?>
                                        <option value="<?= $srcrow["id"];?>">
                                            <?= $srcrow["class"];?>
                                        </option>
                                    <?php
                                }
                            }
                        ?>
                    </select>
                </p>
            </span>
            <span>
                <p>Amount: </p>
                <p><input type="text" name="amt" id="amt" placeholder="0.00" required></p>
            </span>
            <span>
                <p>Details: </p>
                <p>
                    <textarea name="detail" id="detail" placeholder="Enter some request details here... " required></textarea>
                </p>
            </span>
            <span id="frmcls">
                <p>
                    <button data-clsnew>
                        Close
                    </button>
                </p>
            </span>
            <span id="lastspan">
                <p>
                    <button data-canc>
                        Cancel
                    </button>
                </p>
                <p>
                    <button>
                        Submit
                    </button>
                </p>
            </span>
        <?php
    }
?>