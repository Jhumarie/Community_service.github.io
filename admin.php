<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Admin - Log In</title>
</head>
<body>

        <?php

            $adminUser = "admin@gmail.com";
            $adminPass = "adminadmin";

            if(isset($_POST['login'])){
                $adminEmail = $_POST['admin_user'];
                $adminPassword = $_POST['admin_password'];

                $hash = password_hash($adminPassword, PASSWORD_DEFAULT);

                if(empty($adminEmail) || empty($adminPassword)){
                    echo "<div class='error'>All fields are required</div>";
                }
                elseif($adminEmail !== $adminUser){
                    echo "<div class='error'>Invalid Credentials</div>";
                }
                elseif($adminPassword !== $adminPass){
                    echo "<div class='error'>Invalid Credentials</div>";
                }
                elseif($adminEmail == $adminUser && password_verify($adminPassword, $hash)){
                    header("Location: adminHomePage.php");
                }
            }
        ?>

        <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
            <h2>ADMIN</h2>
            <div class="user-box">
                <input type="email" name="admin_user" placeholder="Enter your email" required autocomplete="off"/><br/>
                <input type="password" name="admin_password" placeholder="Enter your password" required autocomplete="off"/><br/>
                <input type="submit" class="submit-btn" name="login" value="LOGIN"/><br/>
                <a href="index.html" class="back-btn">BACK</a>
            </div>
        </form>

</body>
</html>