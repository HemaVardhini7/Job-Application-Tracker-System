<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body>
    <!-- <main> -->
    <!-- <h1>Job Tracker</h1> -->
    <div class="form-section"> 
        <h1 class="main-title">Job Tracker</h1>
    <div class="container">
        <h2>Login In</h2>
        <p class="subtitle">Enter your credentials below</p>
        <form action="#" method="post">
            
            <div class="field">
                <label for="email">Email: </label>
                <input type="email" name="email" required>
            </div>
            <div class="field">
                <label for="password">Password: </label>
                <input type="password" name="password" required>
            </div>
            <a class="register-link" href="register.php">Do not have account? Register</a>
            <div class="buttons">
                <button class="clear" type="reset">Clear</button>
                <button class="login" type="submit" name="Login">Login</button>
            </div>
            </div>
            </div>
        </form>
<!-- </main> -->
</body>
</html>
<?php
include "jobDb.php";
session_start();
$obj = new Job();

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $email = $_POST["email"];
    $password = $_POST["password"];

    $result = $obj->login($email,$password);
    if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      

    if (password_verify($password, $row['password'])) {
        $id = $row['id'];
        $_SESSION['user_id'] = $id;
        header("Location: index.php");
        //  echo "Login successful!";
      } 
      else 
      {
         echo "Wrong password!";
      }
   } 
   else 
   {
      echo "Email not found!";
   }
}
?>

