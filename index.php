<?php
include "jobDb.php";
$obj = new Job();

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

?>