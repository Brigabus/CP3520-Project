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
  $course_ID = $_POST['course_ID'];
  $room_ID = $_POST['room_ID'];
  $startTime = $_POST['startTime'];
  $endTime = $_POST['endTime'];
  $bookingUser = $_POST['bookingUser'];

  if(strtotime($endTime) <= strtotime($startTime)){
    if($_SESSION['role'] === "Administrator"){
      $goBack = "<a href='newBooking3.php'>Create a new Booking</a>";
    }else{
      $goBack = "<a href='newBooking.php'>Create a new Booking</a>";
    }
    die("Error: End time must be after start time.<br>" . $goBack);

  }

  $overlapCheck = $conn->prepare("
        SELECT COUNT(*) AS overlap
        FROM bookings
        WHERE room_ID = ?
          AND status = 'accepted'
          AND NOT (endTime <= ? OR startTime >= ?)
    ");
  $overlapCheck->bind_param("iss", $room_ID, $startTime, $endTime);
  $overlapCheck->execute();
  $res = $overlapCheck->get_result();
  $row = $res->fetch_object();
  $overlapCheck->close();

  if($row->overlap > 0){
    die("Error: This room already has a booking that overlaps with these times.<br><a href='newBooking.php'>Create a new Booking</a>");
  }else{
    $insert = $conn->prepare("INSERT INTO bookings (status, startTime, endTime, course_ID, instructor_ID, room_ID)
                              VALUES ('pending', ?, ?, ?, ?, ?)");
    $insert->bind_param("ssiii", $startTime, $endTime, $course_ID, $bookingUser, $room_ID);

    if ($insert->execute()) {
      header("Location: bookings.php?nbmsg=Booking+request+created+successfully.");
    } else {
      die("Error creating booking.<br><a href='newBooking.php'>Create a new Booking</a>");
    }
    $insert->close();
  }
}

$conn->close();
?>
