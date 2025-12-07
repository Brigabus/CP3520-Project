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

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $roomID = $_POST['roomID'];
  $roomCap = $_POST['roomCap'];
  $roomLoc = $_POST['roomLoc'];
  $roomTech = $_POST['roomTech'];

  $update = $conn->prepare("UPDATE rooms
                                    SET capacity = ?,
                                        location = ?,
                                        availableTech = ?
                                    WHERE room_ID = ?;");


  $update->bind_param("issi", $roomCap, $roomLoc, $roomTech, $roomID);
  $update->execute();
  header("Location: bookableRooms.php?msg=Room+updated.");
} else {
  header("Location: bookableRooms.php?msg=Error+updating+room.");
}

$conn->close();
?>
