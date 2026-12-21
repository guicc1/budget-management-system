<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_POST["user"])){
        if(!empty($_POST["user"])){
            $id = $_POST["user"];

            $sel = "SELECT * FROM `users` a WHERE id = '$id'";
            
            $res = mysqli_query($conn, $sel);

            if($res){
                if(mysqli_num_rows($res) > 0){
                    $row = mysqli_fetch_assoc($res);

                    $last = ucfirst($row["last"]);
                    $first = ucfirst($row["first"]);
                    $mid = ucfirst($row["mid"]);
                    $dept = $row["dept"];

                    $selAdmin = "";
                    $selUser = "";

                    if($row["level"] === "1"){
                        $level = "Administrator";
                    }else{
                        $level = "User";
                    }

                    if($row["level"] === "1"){
                        $selAdmin = "selected";
                    }else{
                        $selUser = "selected";
                    }

                    $btn = "";
                    $act = "";

                    if($id){
                        $btn = "Cancel";
                        $act = "2";
                    }else{
                        $btn = "Add";
                        $act = "1";
                    }

                    ?>
                        <span>
                            <p>
                                Department: 
                            </p>
                            <p>
                                <select name="dept" id="dept" required>
                                    <?php
                                        include("dsel.php");
                                    ?>
                                </select>
                                <button>
                                    <img src="../../assets/plus.png">
                                </button>
                            </p>
                        </span>
                        <span>
                            <p>
                                Username: 
                            </p>
                            <p>
                                <input type="text" name="user" id="user" value="<?=$row["user"]?>" placeholder="e.g. 123456 - must be unique username">
                            </p>
                        </span>
                        <span>
                            <p>
                                Password: 
                            </p>
                            <p>
                                <input type="password" name="pass" id="pass" value="<?=$row["pass"]?>" placeholder="Click generate to create password" title="Generate a new password by clicking generate button." readonly>
                                <button>
                                    Generate
                                </button>
                            </p>
                        </span>
                        <span>
                            <p>
                                First Name:
                            </p>
                            <p>
                                <input type="text" name="first" id="first" value="<?=$first?>" placeholder="Enter your first name here...">
                            </p>
                        </span>
                        <span>
                            <p>
                                Middle Name:
                            </p>
                            <p>
                                <input type="text" name="mid" id="mid" value="<?=$mid?>" placeholder="Enter your middle name here...">
                            </p>
                        </span>
                        <span>
                            <p>
                                Last Name:
                            </p>
                            <p>
                                <input type="text" name="last" id="last" value="<?=$last?>" placeholder="Enter your last name here...">
                            </p>
                        </span>
                        <span>
                            <button data-act="<?=$act?>">
                                <?=$btn?>
                            </button>
                            <button>
                                Save
                            </button>
                        </span>
                    <?php
                }
            }
        }
    }else{
        
        ?>
            <span>
                <p>
                    Department: 
                </p>
                <p>
                    <select name="dept" id="dept" required>
                        <option value="0" selected disabled>Departments Option</option>

                        <?php
                        $sel_src = "SELECT * FROM `depts` WHERE `status` = '0' AND `id` != '1'";
                        $res = mysqli_query($conn, $sel_src);

                        if ($res) {
                            while ($drow = mysqli_fetch_assoc($res)) {

                                ?>
                                    <option value="<?= $drow["id"]; ?>">
                                        <?= htmlspecialchars($drow["dept"]); ?>
                                    </option>
                                <?php
                            }
                        }
                        ?>
                    </select>
                    <button>
                        <img src="../../assets/plus.png">
                    </button>
                </p>
            </span>
            <span>
                <p>
                    Username:
                </p>
                <p>
                    <input type="text" name="user" id="user" placeholder="Must be unique.">
                </p>
            </span>
            <span>
                <p>
                    Password: 
                </p>
                <p>
                    <input type="password" name="pass" id="pass" value="" placeholder="Click generate to create password" title="Generate a new password by clicking generate button." readonly>
                    <button>
                        Generate
                    </button>
                </p>
            </span>
            <span>
                <p>
                    First Name:
                </p>
                <p>
                    <input type="text" name="first" id="first" placeholder="Enter your first name here...">
                </p>
            </span>
            <span>
                <p>
                    Middle Name:
                </p>
                <p>
                    <input type="text" name="mid" id="mid" placeholder="Enter your middle name here...">
                </p>
            </span>
            <span>
                <p>
                    Last Name:
                </p>
                <p>
                    <input type="text" name="last" id="last" placeholder="Enter your last name here...">
                </p>
            </span>
            <span>
                <button data-act="1">
                    Add
                </button>
                <button disabled>
                    Save
                </button>
            </span>
        <?php
    }
?>

