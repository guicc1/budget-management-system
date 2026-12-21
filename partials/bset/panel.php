<?php
    include( __DIR__ . "/../../partials/db_conn.php");
?>

<span>
    *If an option is missing, visit settings by clicking the button on the top-right corner*
</span>
<span data-sy>
    <span>
        School Year
    </span>
    <select name="sy" id="sy" required>
        <?php
            include(__DIR__ . "/../../partials/sy/sy-sel.php");
        ?>
    </select>
</span>
<span data-fund>
    <span>
        Fund Source
    </span>
    <select name="fundsrc" id="fundsrc" required>
        <option value="0" disabled selected>
            Select Source
        </option>

        <?php
            include("fund-sel.php");
        ?>
    </select>
</span>

<span data-inc>
    <span>
        Source of Income
    </span>
    <select name="srcinc" id="srcinc" disabled required>
        <option value="0" disabled selected>
            Select Fund Source First
        </option>
    </select>
</span>

<span data-sem>
    <span>
        Semester
    </span>
    <select name="sem" id="sem" disabled required>
        <option value="0" disabled selected>
            Select Semester
        </option>

        <?php
            $select = "SELECT * FROM `sem` ORDER BY `sem` ASC";
            $res = mysqli_query($conn, $select);

            if($res){
                if(mysqli_num_rows($res) > 0){
                    while($row = mysqli_fetch_assoc($res)){
                        $id = $row["id"];
                        $src = $row["sem"];

                        ?>
                            <option value="<?=$id?>">
                                <?=$src?>
                            </option>
                        <?php
                    }
                }
            }
        ?>
    </select>
</span>

<span data-amt>
    <span>
        Amount
    </span>
    <input type="text" name="amt" id="amt" placeholder="0.00" disabled required>
</span>

<span data-btn>
    <input type="submit" name="submit" id="submit" value="Add Entry" disabled>
</span>
