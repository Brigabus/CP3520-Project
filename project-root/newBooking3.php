<?php
session_start();

if(empty($_SESSION['email']) || empty($_SESSION['role'])){
  print("Access to database denied. Please ");
  echo '<a href="index.php">Log in</a>';
  exit();
}elseif($_SESSION['role'] != "Administrator"){
  print("Only adminstrators may access this page. ");
  echo '<a href="landing.php">Go Back</a>';
  exit();
}else{
  $email = $_SESSION['email'];
  $role = $_SESSION['role'];
  $firstName = $_SESSION['firstName'];
  $lastName = $_SESSION['lastName'];
  $userID = $_SESSION['userID'];
}

$servername = "localhost";
$username = "cp3520_user";
$password = "projectpass";
$dbname = "CP3520_04";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

?>

<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <title>Create New Booking</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Create New Booking</h1>
<hr>
<a href="bookings.php">back</a>

<h2>Create booking for which instructor?</h2>
<form method="POST" action="newBooking.php">
  <select name="adminInst_ID" required>
    <?php
    $instructors = $conn->query("SELECT * FROM instructors");
    while($row = $instructors->fetch_object()){
      echo "<option value='" . $row->instructor_ID . "'>" . $row->firstName . " " . $row->lastName  .  "</option>";
    }
    $instructors->close();
    ?>
  </select>
  <input type="submit" value="Create a booking for this instructor">
</form>
