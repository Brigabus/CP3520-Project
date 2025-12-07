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
  <title>Admin Actions</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Administrator Actions</h1>

<form action="logout.php" method="post">
  <button type="submit" style="position: absolute; right: 20px; top: 20px;">Logout</button>
</form>

<a href="landing.php">back</a>
<hr>

<h2>Available actions...</h2>
<li>
  <a href="newUser.php">Create new User</a><br>
  <a href="userAccounts.php">Manage User Accounts</a><br>




</li>


</body>
</html>
