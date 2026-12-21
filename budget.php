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
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<title>Budget Entries</title>

		<?php 
			include("partials/header.php");
		?>
	</head>

	<body loading="lazy">
		<div class="container enroll">
			<div class="nav-cont" data-hide>
				<?php
					include("partials/nav.php");
				?>
			</div>

			<div class="main-content budget">
				<div class="sy-pan">
					<?php
						include("partials/sy/sy-pan.php");
					?>
				</div>

				<?php
					include("bset.php");
				?>

				<div data-top>
					<div data-topbtn>
						<span data-title>
							Source of Income
						</span>
						<div>
							<span>
								<p>
								Total GAA
								</p>
								<p>
									<?php
										include("partials/bset/gaa.php");
									?>
								</p>
							</span>
							<span>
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
						<span data-set>
							<a href="#settings">
								<img src="assets/setting.png">
								Settings
							</a>
						</span>
					</div>
				</div>
				<div data-input>
					<form method="post" autocomplete="off">
						<?php
							include("partials/bset/panel.php");
						?>
					</form>
				</div>

				<div data-tabs>
					<div>
						<?php
							include("partials/bset/tables.php");
						?>
					</div>
					<div>
						<div data-totals>
							<?php
								include("partials/bset/totals.php");
							?>
						</div>
					</div>
				</div>

				<div data-ttion>
					<div>
						<p>
							Tuition Fees
						</p>
						<div>
							<?php
								include("partials/bset/tuition.php");
							?>
						</div>
						<span>
							<p>
								Add Tuition Fee
							</p>
							<p style="grid-template: none">
								<select name="sy" style="display: none">
									<?php
										include("partials/sy/sy-sel.php");
									?>
								</select>
								<select name="sem" id="sem">
									<?php
										include("partials/bset/tuition-sel.php");
									?>
								</select>
							</p>
							<p>
								<input type="text" name="tuition" id="tuition" placeholder="0.00">
							</p>
							<p>
								<button>
									Add Tuition
								</button>
							</p>
						</span>
					</div>
				</div>
			</div>
		</div>
	</body>
</html>

<script>
	$(function(){
		$(".nav a").removeClass("active");
		$(".nav a#enrolled").addClass("active");
	});
</script>
