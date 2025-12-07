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


if($_SERVER['REQUEST_METHOD'] === "POST"){
  $roomID = $_POST['roomID'];
  $roomCap = $_POST['roomCap'];
  $roomLoc = $_POST['roomLoc'];
  $roomTech = $_POST['roomTech'];

  $stmt = $conn->prepare("SELECT * FROM rooms WHERE room_ID = ?");
  $stmt->bind_param("s", $roomID);
  $stmt->execute();
  $result = $stmt->get_result();

  if($result->num_rows > 0){
    $stmt->close();
    $conn->close();
    header("Location: newRoom.php?msg=A+room+with+that+ID+already+exists.");
    exit();
  }

  $stmt = $conn->prepare("INSERT INTO rooms(room_ID, capacity, location, availableTech) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("iiss", $roomID, $roomCap, $roomLoc, $roomTech);
  if($stmt->execute()){
    $stmt->close();
    $conn->close();
    header("Location: newRoom.php?msg=Room+Created+Successfully");
    exit();
  }else{
    $stmt->close();
    $conn->close();
    header("Location: newRoom.php?msg=Error+Creating+Room");
    exit();
  }
}
?>
