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
		<title>Program of Receipts & Expenditures</title>

		<?php
			include("partials/header.php");
			
		?>
	</head>

	<body loading="lazy">
		<div class="container" data-pne>
			<div class="nav-cont" data-hide>
				<?php
					include("partials/nav.php");
				?>
			</div>

			<div class="main-content pne">
				<?php
					include("forms.php");
				?>
				
				<div class="header-content pne">
					<div data-pne-title>
						<h4>
							Program and Expenditures	
						</h4>
					</div>
					<div data-pne-panel>
						<form method="post" id="forms" autocomplete="off">
							<?php
								include("frmpanel.php");
							?>
						</form>
					</div>
					<div data-pne-totals>
						<div data-est-inc>
							<p>
								<img src="assets/info.png" title="Click to view breakdown">
								<span>
									Total Estimated Income
								</span>
							</p>
							<p>
								<?php
									include("estinc.php");
								?>
							</p>
							<div data-pop>
								<?php
									include("estincpop.php");
								?>
							</div>
						</div>
						<div data-est-exp>
							<p>
								Total Estimated Expenses
							</p>
							<p>
								<?php
									include("estexp.php");
								?>
							</p>
						</div>
						<div data-est-exp>
							<p>
								Balance
							</p>
							<p>
								<?php
									include("partials/bset/balance.php");
								?>
							</p>
						</div>
						<div>
							<div data-totals>
								<?php
									include("partials/bset/totals.php");
								?>
							</div>
						</div>
					</div>
					<div data-pne-filters>
						<span>
							Summary
						</span>
						<select name="pne-src" id="pne-src">
							<option value="0"> All </option>
							<?php
								include("partials/bset/fund-sel.php");
							?>
						</select>
					</div>
					<div data-pne-table>
						<div>
							<table>
								<thead>
									<th>Program Project Activity (PPA)</th>
									<th>Personal Services</th>
									<th>Maintenance and Other Operating Expenses</th>
									<th>Capital Outlay</th>
									<th>Total</th>
								</thead>
								<tbody>
									<?php
										include("partials/records/filters.php");
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div data-addt-pne>
					<?php 
						include("receipts.php");
					?>
				</div>
			</div>
		</div>
	</body>
</html>

<script>
	$(function(){
		$(".nav a").removeClass("active");
		$(".nav a#receipts").addClass("active");
	});
</script>