<?php
session_start();

if(empty($_SESSION['email']) || empty($_SESSION['role'])){
  print("Access to database denied. Please ");
  echo '<a href="index.php">Log in</a>';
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

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $bookingID = $_POST['delete_booking_ID'];

  $delete = $conn->prepare("DELETE FROM bookings WHERE booking_ID = ?");
  $delete->bind_param("i", $bookingID);
  $delete->execute();
  $deleteDB = $conn->prepare("DELETE FROM bookingdecision WHERE booking_ID = ?");
  $deleteDB->bind_param("i", $bookingID);
  $deleteDB->execute();
  $deleteDB->close();
  header("Location: " . $_SERVER['HTTP_REFERER'] . "?cnmsg=Booking+deleted.");
} else {
  header("Location: " . $_SERVER['HTTP_REFERER'] . "?cnmsg=Cannot+delete+this+booking.");
}

$conn->close();
?>
