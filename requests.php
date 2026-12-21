<!DOCTYPE html>
<?php
	include_once("partials/db_conn.php");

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
		<?php 
			include("partials/header.php");
		?>
		
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Office Supplies Requests</title>
	</head>

	<body loading="lazy">
		<div class="container" data-reqs>
			<div class="nav-cont" data-hide>
				<?php
					include("partials/nav.php");
				?>
			</div>

			<div class="main-content req">
				<span data-head-req>
					<?php
						if(isset($_SESSION["level"])){
							if($_SESSION["level"] !== "1"){
								?>
									<span>
										Request Budget
									</span>

									<button data-new>
										New Request
									</button>
								<?php
							}else{
								?>
									<span>
										Budget Requests
									</span>
								<?php
							}
						}
					?>
				</span>
				<div>
					<div>
						<div>
							<table>
								<thead>
									<th>Request Date</th>
									<th>Acquisition Date</th>
									<th>Department</th>
									<th>Source Of Fund</th>
									<th>Expense Class</th>
									<th>Budget Class</th>
									<th>Amount</th>
									<th>Details</th>
									<th>Status</th>
									<th>Action</th>
								</thead>
								<tbody>
									<?php
									if(isset($_SESSION["level"])){
										if($_SESSION["level"] !== "1"){
											include("partials/reqs/user-det.php");
										}else{
											include("partials/reqs/temp.php");
										}
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
					<div data-stats>
						<p>
							Approved Requests
						</p>
						<div>
							<table>
								<thead>
									<th>Request Date</th>
									<th>Acquisition Date</th>
									<th>Department</th>
									<th>Source Of Fund</th>
									<th>Expense Class</th>
									<th>Budget Class</th>
									<th>Amount</th>
									<th>Details</th>
								</thead>
								<tbody>
									<?php
										if(isset($_SESSION["level"])){
											if($_SESSION["level"] !== "1"){
												include("partials/reqs/stat-u.php");
											}else{
												include("partials/reqs/stat-ad.php");
											}
										}
									?>
								</tbody>
							</table>
						</div>
						<p>
							<span>
								Denied Requests
							</span>
						</p>
						<div>
							<table>
								<thead>
									<th>Request Date</th>
									<th>Acquisition Date</th>
									<th>Department</th>
									<th>Source Of Fund</th>
									<th>Expense Class</th>
									<th>Budget Class</th>
									<th>Amount</th>
									<th>Details</th>
								</thead>
								<tbody>
									<?php
									if(isset($_SESSION["level"])){
										if($_SESSION["level"] !== "1"){
											include("partials/reqs/stat-u1.php");
										}else{
											include("partials/reqs/stat-ad1.php");
										}
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div>
					<form method="post" autocomplete="off">
						<?php
							if(isset($_SESSION["level"])){
								if($_SESSION["level"] !== "1"){
									include("partials/reqs/new.php");
								}else{
									include("partials/reqs/details.php");
								}
							}
						?>
					</form>
				</div>
				<?php
					if(isset($_SESSION["level"])){
						if($_SESSION["level"] === "1"){
							?>
								<button title="Archive">
									<img src="assets/archive.png">
									<span>
										Archive
									</span>
								</button>
							<?php
						}
					}
				?>
			</div>
		</div>
	</body>
</html>

<script>
	$(function(){
		$(".nav a").removeClass("active");
		$(".nav a#request").addClass("active");
	});
</script>