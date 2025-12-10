<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="registerPage.css">
    <title>Register</title>
</head>
<body>

    <?php
        if(isset($_POST["register"])){
            $firstName = $_POST["firstName"];
            $lastName = $_POST["lastName"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $repeatPassword = $_POST["repeatPassword"];
            
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $error = array();

            if(empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($repeatPassword)){
                array_push($error, "<div class='error'>All fields are required *</div>");
            }
            elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                array_push($error, "<div class'error'>Email is not valid *</div>");
            }
            elseif(strlen($password) < 8){
                array_push($error, "<div class='error'>Password must be at least 8 characters *</div>");
            }
            elseif($password !== $repeatPassword){
                array_push($error, "<div class='error'>Password does not match *</div>");
            }

            if(count($error) > 0){
            foreach($error as $errors){
                echo "<div class='error'>$errors</div>";
                }
            }
            else{
                require_once "database.php";
                $sql = "INSERT INTO admin_login (first_name, last_name, email, password)
                VALUES (?, ?, ?, ?)";
                $stmt = mysqli_stmt_init($conn);
                $prepareStmt = mysqli_stmt_prepare($stmt, $sql);

                if($prepareStmt){
                    mysqli_stmt_bind_param($stmt, "ssss", $firstName, $lastName, $email, $hash);
                    mysqli_stmt_execute($stmt);
                    echo "<div class='successfully_regis'>You are registered successfully</div>";
                }
                else{
                    die("Something went wrong");
                }
            }

        }
    ?>
    
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
        <h2>REGISTER</h2>
        <div class="form-container">
            <input type="text" name="firstName" placeholder="First Name:" required autocomplete="off"><br/>

            <input type="text" name="lastName" placeholder="Last Name:" required autocomplete="off"><br/>

            <input type="email" name="email" placeholder="Email:" required autocomplete="off"><br/>

            <input type="password" name="password" placeholder="Password:" required autocomplete="off"><br/>

            <input type="password" name="repeatPassword" placeholder="Repeat Password:" required autocomplete="off"><br/>
            <input type="submit" class="register-btn" value="Register" name="register">
            <p>Already have account? <a href="loginPage.php">Login</a></p>
        </div>
    </form>

</body>
</html>