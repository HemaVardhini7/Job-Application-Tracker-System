<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body>
    <div class="form-section">
    <h1 class="main-title">Job Tracker</h1>
    <div class="container">
        <h2>Create Account</h2>
        <p class="subtitle">Track Your Job With Us</p>
        <form action="#" method="post">
            <div class="field">
                <label for="name">Full Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" name="email" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" name="password" required>
            </div>
            <a class="register-link" href="login.php">Already have an account? Sign In</a>
            <div class="buttons">
                <button class="clear" type="reset">CLEAR</button>
                <button class="register" type="submit" name="register">REGISTER</button>
            </div>
            </div>
            </div>
        </form>
</body>
</html>
<?php
include "jobDb.php";
$obj = new Job();

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $ins = $obj->insertstudent($name,$email,$password);
    if($ins)
    {
        header("Location: login.php");
    }
    else{
        echo "Error in inserting";
    }
}
?>
