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
		<title>Reports</title>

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

			<div class="main-content arc rep">
				<div data-sign-pan>
					<div>
						<a href="#" title="Back">
							<img src="assets/back.png">
						</a>
						<div data-s-l>
							<span>
								Add Signatory
							</span>
							<form method="post" data-form>
								<p>
									<span>
										Label:
									</span>
									<select name="sign">
										<option value="0" selected>
											Unassign
										</option>
										<option value="1">
											Prepared by
										</option>
										<option value="2">
											Certified Correct
										</option>
										<option value="3">
											Recommending Approval
										</option>
										<option value="4">
											Approved by
										</option>
									</select>
								</p>

								<p>
									<span>
										Name:
									</span>
									<input type="text" name="name" placeholder="e.g. Juan Dela Cruz">
								</p>

								<p>
									<span>
										Position:
									</span>
									<input type="text" name="pos" placeholder="e.g. Campus Budget Office">
								</p>
								
								<p>
									<button>
										Add
									</button>
									<button>
										Save
									</button>
								</p>
							</form>
						</div>
						<div data-s-r>
							<div>
								<table>
									<thead>
										<th>Name</th>
										<th>Position</th>
										<th>Label</th>
										<th>Actions</th>
									</thead>
									<tbody>
										<?php
											include("partials/reps/signs.php");
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
				<div class="header-content arc rep">
					<span>
                        <p>
                            <span>
                                <span>
                                    Report to generate
                                </span>
                                <select name="reps">
                                    <option value="0" disabled selected>
                                        Select Category
                                    </option>
                                    <option value="1">
                                        Source Of Income
                                    </option>
                                    <option value="2">
                                        Program and Expenditure
                                    </option>
                                </select>
                            </span>
                            <span>
                                <span>
                                    School Year
                                </span>
                                <select name="sy">
                                    <?php
                                        include(__DIR__ . "/partials/sy/sy-sel.php")
                                    ?>
                                </select>
                            </span>
							<span>
								<button>
									Add Signatories
								</button>
							</span>
                            <span>
                                <button id="expdf">
                                    Export PDF
                                </button>
                            </span>
                        </p>
					</span>

					<div>
						<?php
                            include("partials/reps/reps.php");
                        ?>
					</div>
				</div>
			</div>
		</div>
	</body>
</html>

<script>
	$(function(){
		$(".nav a").removeClass("active");
		$(".nav a#reps").addClass("active");

		$("#expdf").on("click", function(){
			window.open("pdf.php", "_blank");
		});
	});
</script>