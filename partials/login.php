<?php
    if(!isset($_SESSION["logid"])){
        ?>
            <div class="login">
                <form method="post" class="log" autocomplete="off">
                    <p class="close">
                        <span>
                            Enter your credentials
                        </span>
                        
                    </p>
                    <p>
                        <span>
                            <input type="text" name="user" id="user" placeholder="User ID" required>
                        </span>
                    </p>
                    <p>
                        <span>
                            <input type="password" name="pass" id="pass" placeholder="Password" required>
                        </span>
                    </p>
                    <p>
                        <span>
                            <a href="forgot.php">
                                Forgot Password
                            </a>
                        </span>
                    </p>
                    <p>
                        <input type="submit" name="login" value="Log In">
                    </p>
                </form>
            </div>
        <?php
    }
?>