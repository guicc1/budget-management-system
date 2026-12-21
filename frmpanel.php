<?php
    include("partials/db_conn.php");
?>

<div class="form-container form">
    <p>
        <span>
            <span>Fund Source</span>

            <select name="fund" id="fund">
                <option value="0" selected disabled> Fund Source Option </option>
                <?php
                    $select = "SELECT * FROM `fund_src`";
                    $res = mysqli_query($conn, $select);

                    if($res){
                        while($rows = mysqli_fetch_assoc($res)){
                            ?>
                                <option value="<?=$rows["id"]?>">
                                    <?=$rows["src"]?>
                                </option>
                            <?php
                        }
                    }
                ?>
            </select>
        </span>

        <span>
            <span>School Year</span>

            <select name="sy">
                <option value="0" selected disabled> School Year Option </option>
                <?php
                    $select = "SELECT * FROM `sy` WHERE `status` IN ('0', '3')";
                    $res = mysqli_query($conn, $select);

                    if($res){
                        while($rows = mysqli_fetch_assoc($res)){
                            ?>
                                <option value="<?=$rows["sy"]?>">
                                    <?=$rows["sy"]?>
                                </option>
                            <?php
                        }
                    }
                ?>
            </select>
        </span>
    </p>
    <p>
        <span>
            <span>Expense Class</span>

            <select name="xpn" id="xpn">
                <option value="0" selected disabled> Expense Class Option </option>
                <?php
                    $select = "SELECT * FROM `xpn_class` ORDER BY `class` ASC";
                    $res = mysqli_query($conn, $select);

                    if($res){
                        while($rows = mysqli_fetch_assoc($res)){
                            ?>
                                <option value="<?=$rows["id"]?>">
                                    <?=$rows["class"]?>
                                </option>
                            <?php
                        }
                    }
                ?>
            </select>
        </span>

        <span>
            <span>
                <span>Sub-expense Class</span>

                <span id="uac">
                    <i style="font: italic 600 1.8dvh poppins;">(Select a sub-class)</i>
                </span>
            </span>

            <select name="sub" id="sub" disabled>
                <option value="0" selected disabled> Select an Expense Class first </option>
            </select>
        </span>
    </p>
    <p>
        <span>
            <span>Total</span>

            <input type="text" name="total" id="total" placeholder="0.00">
        </span>

        <span>
            <span>Budget Classification</span>

            <select name="bgt" id="bgt">
                <option value="0" selected disabled> Budget Class Option </option>
                <?php
                    $select = "SELECT * FROM `bgt_class`";
                    $res = mysqli_query($conn, $select);

                    if($res){
                        while($rows = mysqli_fetch_assoc($res)){
                            ?>
                                <option value="<?=$rows["id"]?>">
                                    <?=$rows["class"]?>
                                </option>
                            <?php
                        }
                    }
                ?>
            </select>
        </span>
    </p>
    <p>
        <span>
            <img src="assets/setting.png" title="Customize">
        </span>
        <input type="submit" name="submit" value="Submit">
    </p>
</div>
