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
  $bookingID = $_POST['accept_booking_ID'];

  $update = $conn->prepare("UPDATE bookings SET status = 'accepted' WHERE booking_ID = ?");
  $update->bind_param("i", $bookingID);
  $update->execute();
  $newBD = $conn->prepare("INSERT INTO bookingdecision(booking_ID, admin_ID, decisionTimestamp) VALUES (?, ?, CURRENT_TIME())");
  $newBD->bind_param("ii", $bookingID, $userID);
  $newBD->execute();
  $newBD->close();
  header("Location: " . $_SERVER['HTTP_REFERER'] . "?cnmsg=Booking+accepted.");
} else {
  header("Location: " . $_SERVER['HTTP_REFERER'] . "?cnmsg=Cannot+accept+this+booking.");
}

$conn->close();
?>
