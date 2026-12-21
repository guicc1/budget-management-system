<!DOCTYPE html>

<?php
	include_once("partials/db_conn.php");

	if(isset($_SESSION["level"])){
		if($_SESSION["level"] !== "1"){
			header("Location: requests.php");
			exit;
		}
	}

	if(isset($_SESSION["logid"])){
        $user = $_SESSION["logid"];

        $select = mysqli_query($conn, "SELECT * FROM `users` WHERE `user` = '$user'");

        if(mysqli_num_rows($select) > 0){
            $row = mysqli_fetch_assoc($select);

            if($row["status"] === "0"){
                header("Location: account.php?new=true");
                exit;
            }else if($row["status"] === "2"){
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
		<title>Users</title>

		<?php
            include("partials/header.php");
            
        ?>
	</head>

	<body loading="lazy">
        <form method="post" data-users autocomplete="off">
            <div class="container users">
                <div class="nav-cont" data-hide>
                    <?php
                        include("partials/nav.php");
                    ?>
                </div>

                <div class="main-content users">
                    <span data-d-m>
                        <?php
                            include("partials/users/depts.php");
                        ?>
                    </span>
                    <div class="header-content users">

                        <div class="users">
                            <h2>
                                Users Management
                            </h2>
                        </div>

                        <div class="form-container users">
                            <div>
                                <p>
                                    Add User
                                </p>
                                <span data-users>
                                    <?php
                                        include("partials/users/edit.php");
                                    ?>
                                </span>
                            </div>
                            <div>
                                <div>
                                    <table>
                                    <thead>
                                        <!-- <th>Level</th>
                                        <th>Full Name</th> -->
                                        <th>User ID</th>
                                        <th>Department</th>
                                        <th>Action</th>
                                    </thead>
                                    <tbody>
                                        <?php
                                            include("partials/users/users.php");
                                        ?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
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
		$(".nav a#users").addClass("active");

        let acc = $("a#accs");
        let accs = $("a.accs");

        $("img:last-child", acc).css({"rotate": "180deg"});
        accs.fadeIn(300).css("display", "grid");
	});
</script>