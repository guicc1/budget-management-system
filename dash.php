<div class="main-content dash-main">
    <div class="header-content dash">
        <div class="top">
            <span>
                <span>
                    <img src="assets/reqs.png" title="Requests">
                </span>

                <sup>
                    <?php
                        include("notif-ct.php");
                    ?>
                </sup>
            </span>

            <div data-reqs>
                <span>
                    <span>
                        Requests
                    </span>
                    <span>
                        Clear
                    </span>
                </span>
                <span>
                    <?php 
                        include("notif.php");
                    ?>
                </span>
                
                <span>
                    <u>
                        Close
                    </u>
                </span>
            </div>
        </div>

        <div class="mid1">
            <?php
                if(isset($_SESSION["logid"])){
                    if(!empty($_SESSION["logid"])){
                        $id = $_SESSION["logid"];

                        $sel = "SELECT `last`, `first`, `mid`, `level` FROM `users` WHERE `user` = '$id'";
                        $res = mysqli_query($conn, $sel);

                        if($res){
                            if(mysqli_num_rows($res) > 0){
                                $rows = mysqli_fetch_assoc($res);

                                $fullname = ucfirst($rows["last"] . ", " . $rows["first"] . " " . substr($rows["mid"], 0, 1) . ".");

                                if($rows["level"] === "1"){
                                    $level = "Administrator - $id";
                                }else{
                                    $level = "User - $id";
                                }

                                ?>
                                <p>
                                    <?=$fullname;?>
                                </p>
                                <p>
                                    <?=$level;?>
                                </p>
                                <?php
                            }
                        }
                    }
                }
            ?>
        </div>

        <div class="mid2">
            <span>
                <p data-a>
                    Date & Time
                </p>
                <p data-a>
                    <?php
                        include("date.php");
                    ?>
                </p>
                <p data-a>
                    <?php
                        include("time.php");
                    ?>
                </p>
            </span>
        </div>

        <div class="mid3">
            <div data-totals>
                <?php
                    include("partials/bset/totals.php");
                ?>
            </div>
        </div>

        <div class="bot">
            <span data-bot>
                <p>
                    Total GAA
                </p>
                <p>
                    <?php
                        include("partials/bset/gaa.php");
                    ?>
                </p>
            </span>
            
            <span data-bot>
                <p>
                    Balance
                </p>
                <p>
                    <?php
                        include("partials/bset/balance.php");
                    ?>
                </p>
            </span>
        </div>

        <div class="menu">
            <a href="budget.php" data-a>
                <p>
                    Source of Income
                </p>
                <img src="assets/dbudget.png">
            </a>
            
            <a href="records.php" data-c>
                <p>
                    Program & Expenditure
                </p>
                <img src="assets/drep.png">
            </a>
            
            <a href="users.php" data-d>
                <p>
                    User Management
                </p>
                <img src="assets/dusers.png">
            </a>
        </div>
    </div>
</div>

