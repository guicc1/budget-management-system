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
		<title>Archives</title>

		<?php
            include("partials/header.php");
            
        ?>
	</head>

	<body loading="lazy">
		<div class="container arc">
			<div class="nav-cont" data-hide>
				<?php
					include("partials/nav.php");
				?>
			</div>

			<div class="main-content arc">
				<div data-modal>
					<?php
						include("partials/arc/usermod.php");
					?>
				</div>
				<div class="header-content arc">
					<span>
						Archives
					</span>
					<div>
						<div data-arc-budget>
							<?php
								include("partials/arc/budgets.php");
							?>
						</div>
						<div data-arc-tuit>
							<?php
								include("partials/arc/tuition.php");
							?>
						</div>
						<div data-arc-rec>
							<?php
								include("partials/arc/receipts.php");
							?>
						</div>
						<div data-arc-reqs>
							<?php
								include("partials/arc/reqs.php");
							?>
						</div>

						<div data-arc-users>
							<?php
								include("partials/arc/users.php");
							?>
						</div>

						<div data-arc-depts>
							<?php
								include("partials/arc/depts.php");
							?>
						</div>
					</div>
					<span>
						<button title="Delete All">
							<img src="assets/delete.png">
							<span>
								Delete All
							</span>
						</button>
					</span>
				</div>
			</div>
		</div>
	</body>
</html>

<script>
	$(function(){
		$(".nav a").removeClass("active");
		$(".nav a#arc").addClass("active");
	});
</script>