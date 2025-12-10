<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="loginPage.css">
    <title>Resident Log-In</title>
</head>
<body>

    <?php
        if(isset($_POST["login"])){
            $email = $_POST["username"];
            $password = $_POST["password"];

            require_once "database.php";
            $sql = "SELECT * FROM admin_login WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_assoc($result);
            if($user){
                if(password_verify($password, $user["password"])){
                    header("Location: homePage.php");
                    die();
                }
                else{
                    echo "<div class='error'>Invalid username or password *</div>";
                }
            }
            else{
                echo "<div class='error'>Invalid username or password *</div>";
            }
        }

    ?>

    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
        <h2>LOG-IN</h2>
        <div class="user-box">
            <input type="email" name="username" placeholder="Enter your email" required autocomplete="off"/><br/>
            <input type="password" name="password" placeholder="Enter your password" required autocomplete="off"/><br/>
            <input type="submit" class="submit-btn" name="login" value="LOGIN"/><br/>
            <a href="index.html" class="back-btn">BACK</a>
            <p>Don't have an account? <a class="regis" href="registerPage.php">Register</a></p>
        </div>
    </form>

</body>
</html>