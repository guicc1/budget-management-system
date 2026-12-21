<!DOCTYPE html>
<?php
    include_once("partials/db_conn.php");

    if(isset($_SESSION["logid"])){
        $user = $_SESSION["logid"];

        $select = mysqli_query($conn, "SELECT * FROM `users` WHERE `user` = '$user'");

        if(mysqli_num_rows($select) > 0){
            $row = mysqli_fetch_assoc($select);

            if($row["status"] === "2"){
                header("Location: partials/logout.php");
                exit;
            }
        }
    }else{
        header("Location: index.php?login=false");
        exit;
    }
?>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Account Setting</title>

		<?php
            include("partials/header.php");
        ?>
	</head>

	<body loading="lazy">
        <form method="post" id="accs" autocomplete="off">
            <div class="container accs">
                <div class="nav-cont" data-hide>
                    <?php
                        include("partials/nav.php");
                    ?>
                </div>

                <div class="main-content accs">
                    <div class="header-content accs">
                        <div class="form-container accs">
                            <?php
                                if(isset($_SESSION["logid"])){
                                    if(!empty($_SESSION["logid"])){
                                        $id = $_SESSION["logid"];

                                        $sel = "SELECT * FROM `users` WHERE `user` = '$id'";
                                        $res = mysqli_query($conn, $sel);
                                        $rows = mysqli_fetch_assoc($res);
                                    }
                                }

                                $stat = $rows["status"];

                                if($stat !== "0"){
                                    ?>
                                        <p> 
                                            <label for="first">
                                                Firstname
                                            </label>
                                            <input type="text" name="first" id="first" placeholder="Enter your firstname" value="<?=$rows["first"]?>" required>
                                        </p>
                                        <p> 
                                            <label for="mid">
                                                Middlename
                                            </label>
                                            <input type="text" name="mid" id="mid" placeholder="Enter your middlename" value="<?=$rows["mid"]?>" required>
                                        </p>
                                        <p>
                                            <label for="last">
                                                Lastname
                                            </label>
                                            <input type="text" name="last" id="last" placeholder="Enter your lastname" value="<?=$rows["last"]?>" required>
                                        </p>
                                        <p> 
                                            <label for="user">
                                                Username
                                            </label>
                                            <input type="text" name="user" id="user" placeholder="Enter your username" value="<?=$rows["user"]?>" required>
                                        </p>
                                    <?php
                                }
                            ?>
                            <p>
                                <label for="curpass">
                                    Current Password
                                </label>
                                <span class="passInp">
                                    <input type="password" name="curpass" id="curpass" placeholder="Enter current password" required>
                                    <img src="/assets/reveal.png" title="Show Password">
                                </span>
                            </p>
                            <p>
                                <label for="npass">
                                    New Password
                                </label>
                                <span class="passInp">
                                    <input type="password" name="npass" id="npass" placeholder="Enter new password" required pattern="^(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).{8,}$" title="Password must be at least 8 characters, include 1 uppercase letter and 1 symbol">
                                    <img src="/assets/reveal.png" title="Show Password">
                                </span>
                            </p>
                            <div data-p-req>
                                <p data-p-1>
                                    • Must contain atleast 1 capital letter
                                </p>

                                <p data-p-2>
                                    • Must contain atleast 1 symbol (e.g. !@#)
                                </p>

                                <p data-p-3>
                                    • Must contain atleast 1 number
                                </p>

                                <p data-p-4>
                                    • Must be atleast 8 characters long
                                </p>

                                <p data-p-5>
                                    • Cannot be the same as previous password
                                </p>

                            </div>
                            <p>
                                <label for="cpass">
                                    Confirm New Password
                                </label>
                                <span class="passInp">
                                    <input type="password" name="cpass" id="cpass" placeholder="Re-enter new password" required pattern="^(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).{8,}$" title="Password must be at least 8 characters, include 1 uppercase letter and 1 symbol">
                                    <img src="/assets/reveal.png" title="Show Password">
                                </span>
                            </p>
                            <div data-p-req>
                                <p data-p-6>
                                    • Password is confirmed
                                </p>
                            </div>
                            <p>
                                <input type="submit" name="submit" value="Update">
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
	</body>
</html>

<script>
	$(function(){
		$(".nav a").removeClass("active");
		$(".nav a#set").addClass("active");

        let acc = $("a#accs");
        let accs = $("a.accs");

        $("img:last-child", acc).css({"rotate": "180deg"});
        accs.fadeIn(300).css("display", "grid");
	});
</script>