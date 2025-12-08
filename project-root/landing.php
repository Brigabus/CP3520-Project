<?php
session_start();

if(empty($_SESSION['email']) || empty($_SESSION['role'])){
  print("Access to database denied. Please ");
  echo '<a href="index.php">Log in</a>';
  exit();
}else{
  $email = $_SESSION['email'];
  $role = $_SESSION['role'];
  $table = $_SESSION['table'];
}

$servername = "localhost";
$username = "cp3520_user";
$password = "projectpass";
$dbname = "CP3520_04";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error){
  die("Connection Failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();

$stmt->close();
$conn->close();

$row = $result->fetch_object();
$_SESSION['firstName'] = $row->firstName;
$_SESSION['lastName'] = $row->lastName;

if($table === 'administrators'){
  $_SESSION['userID'] = $row->admin_ID;
}else{
  $_SESSION['userID'] = $row->instructor_ID;
}
?>

<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <title>Room Booking System - Home</title>
  <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<h1>Room Booking System - Home</h1>

<a href="logout.php" style="position: absolute; right: 20px; top: 20px; background: #4a8fc7; color: white;">Logout</a>

<!-- There was a <hr> here. Don't know what it was there for but marking where it was incase it breaks something. -Morgan -->

<h2>Welcome, <?php echo $role . ": " . $row->firstName . " " . $row->lastName;?></h2>

<li>
  <a href="bookableRooms.php">View Bookable Rooms</a><br>
  <a href="bookings.php">View Current Bookings</a><br>

  <?php
  if($role === 'Administrator'){
    echo '<a href="adminActions.php">Admin Actions</a><br>';
  }
  ?>

  <a href="manageAccount.php">Change Password</a><br>
</li>

</body>
</html>
