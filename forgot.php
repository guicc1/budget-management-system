<!DOCTYPE html>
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
        <form method="post" id="forgot" autocomplete="off">
			<p>
				Reset Password
			</p>

            <div class="forgot">
				<p id="notif">
					Make sure username exists
				</p>

                <p>
					<span>
						Username:
					</span>
					<span>
						<input type="text" name="user" placeholder="Enter your username..." required>
					</span>
				</p>

				<p>
					<span>
						New password:
					</span>
					<span>
						<input type="password" name="npass" placeholder="Enter a new password..." readonly required>
					</span>
				</p>

				<p>
					<span>
						Confirm password:
					</span>
					<span>
						<input type="password" name="cpass" placeholder="Enter the password to confirm..." readonly required>
					</span>
				</p>
            </div>
			<p>
				<span>
					<button>
						Reset
					</button>
				</span>
				<span>
					<a href="index.php">
						Back to login
					</a>
				</span>
			</p>
        </form>
	</body>
</html>