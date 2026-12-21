<div class="nav-top">
    <p id="sysname">
        Budget Management System
    </p>
    <p id="user">
        <?php
            if(isset($_SESSION["level"], $_SESSION["dept"])){
                $level = $_SESSION["level"];

                if($level === "1"){
                    echo "Administrator";
                }else{
                    echo $_SESSION["dept"];
                }
            }
        ?>
    </p>
</div>
<span id="menu">
    <img src="../assets/menu.png">
</span>
<div class="nav-main">
    <ul class="nav">
        <?php
            if(isset($_SESSION["logid"], $_SESSION["level"])){
                $logid = $_SESSION["logid"];
                $level = $_SESSION["level"];
                
                if(!empty($logid) && !empty($level)){

                    if($level === "1"){
                        ?>
                            <a href="../index.php" id="dash">
                                <img src="/assets/dash.png">
                                <li>
                                    Dashboard
                                </li>
                            </a>
                            <a href="../budget.php" id="enrolled">
                                <img src="/assets/edit.png">
                                <li id="">
                                    Source Of Income
                                </li>
                            </a>
                            <a href="../records.php" id="receipts">
                                <img src="/assets/receipt.png">
                                <li id="">
                                    Program and Expenditure
                                </li>
                            </a>
                            <a href="../requests.php" id="request">
                                <img src="/assets/reqs.png">
                                <li id="">
                                    Requests
                                </li>
                            </a>
                            <a href="../archives.php" id="arc">
                                <img src="/assets/archive.png">
                                <li id="">
                                    Archive
                                </li>
                            </a>
                            <a href="../reports.php" id="reps">
                                <img src="/assets/report.png">
                                <li id="">
                                    Reports
                                </li>
                            </a>
                            <a href="../users.php" id="users">
                                <img src="/assets/accs.png">
                                <li id="">
                                    User Management
                                </li>
                            </a>
                            <a href="account.php" id="set">
                                <img src="/assets/user.png">
                                <li id="">
                                    My Profile
                                </li>
                            </a>
                            <a href="../partials/logout.php">
                                <img src="/assets/logout.png">
                                <li id="">
                                    Logout
                                </li>
                            </a>
                        <?php
                    }else{
                        ?>
                            <a href="../requests.php" id="request">
                                <img src="/assets/reqs.png">
                                <li id="">
                                    Dashboard
                                </li>
                            </a>
                            <a href="../account.php" id="set">
                                <img src="/assets/user.png">
                                <li id="">
                                    Account Settings
                                </li>
                            </a>
                            <a href="../partials/logout.php">
                                <img src="/assets/logout.png">
                                <li id="">
                                    Logout
                                </li>
                            </a>
                        <?php
                    }
                }
            }else{
                ?>
                    <a href="index.php" id="logbtn">
                        <img src="/assets/logout.png">
                        <li id="">
                            Login
                        </li>
                    </a>
                <?php
            }
        ?>
    </ul>
</div>