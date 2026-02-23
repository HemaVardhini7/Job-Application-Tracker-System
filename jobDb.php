<?php
class Job
{
   public $conn;
   public $servername = "localhost";
   public $username = "root";
   public $password = "";
   public $dbname = "jobtracker";

   function __construct()
   {
      $this->conn = new mysqli($this->servername,$this->username,$this->password,$this->dbname);
      if($this->conn)
      {
         echo "Connection successfully!!";
      }
      else
      {
         echo "Connection Error , NOT CONNECTED!!";
      }
   }

   function insertstudent($name,$email,$password)
   {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
      $insert = "insert into users (name,email,password) values('$name', '$email','$hashedPassword')";
      return $this->conn->query($insert);
   }

   function login($email,$password)
   {
      $check = "SELECT * FROM users WHERE email='$email'";
      $result = $this->conn->query($check);
      return $result;
   }

}
?>