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
    }
?>

<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
		<title>Budget Management System</title>
		<?php
			include("partials/header.php");
		?>
	</head>

	<body loading="lazy">
		<div class="container" data-mob-dash>
			<div class="nav-cont" data-hide>
				<?php
					if(isset($_SESSION["logid"])){
						$logid = $_SESSION["logid"];

						if(!empty($logid)){
							include("partials/nav.php");
						}
					}else{
						include("partials/login.php");
					}
				?>
			</div>
			<?php
				if(isset($_SESSION["logid"])){
					$logid = $_SESSION["logid"];
					
					if(!empty($logid)){
						include("dash.php");
						
						echo 
						'
							<script>
								$(function(){
									let cont = $("div.container");
									let nav = $("div.nav-cont");

									cont.removeClass("bg-dash");
									nav.removeClass("nav-log");
								});
							</script>
						';
					}
				}else{
					
					echo 
					'
						<script>
							$(function(){
								let cont = $("div.container");
								let nav = $("div.nav-cont");

								nav.addClass("nav-log");
								$("div.login", nav).fadeIn(1000).css("display", "block");
								cont.addClass("bg-dash");
								$("div.main-content", cont).fadeIn(700).css("display", "grid");
							});
						</script>
					';

					include("land.php");
				}
			?>
		</div>
	</body>
</html>

<script>
	$(function(){
		$(".nav a").removeClass("active");
		$(".nav a#dash").addClass("active");
	});
</script>
