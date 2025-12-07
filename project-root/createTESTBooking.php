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

if($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_ID = $_POST['course_ID'];
  $room_ID = $_POST['room_ID'];
  $startTime = $_POST['startTime'];
  $endTime = $_POST['endTime'];
  $bookingUser = $_POST['bookingUser'];
}

echo "course id: " . $course_ID;
echo "Room id: " . $room_ID;
echo "Start Time: " . $startTime;
echo "End Time: " . $endTime;
echo "Booking user: " . $bookingUser;

?>
