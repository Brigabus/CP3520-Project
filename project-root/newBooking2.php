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

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $course_ID = $_POST['course_ID'];
  $bookingUser = $_POST['bookingUser'];
  $courseName = $conn->query("SELECT name FROM courses WHERE course_ID = $course_ID")->fetch_object()->name;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['course_ID'])){
  header("Location: newBooking.php");
  exit();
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
<h2> <?php echo $_SESSION['firstName'] . ' ' . $_SESSION['lastName']; ?></h2>

<a href="bookings.php">Cancel Booking Creation</a>
<br>
<h2>New booking for <?php echo $courseName . " " . $course_ID ?>:</h2>

<form method="POST" action="createBooking.php">
  <label for="room_ID">Room:</label>
  <select name="room_ID" required>
    <?php
    $techStmt = $conn->prepare("SELECT requiredTech FROM courses WHERE course_ID = ?");
    $techStmt->bind_param("i", $course_ID);
    $techStmt->execute();
    $resTech = $techStmt->get_result();
    $course = $resTech->fetch_object();
    $techStmt->close();

    $requiredTech = $course->requiredTech;

    $roomsStmt = $conn->prepare("SELECT room_ID, location FROM rooms WHERE availableTech = ?");
    $roomsStmt->bind_param("i", $requiredTech);
    $roomsStmt->execute();
    $roomsResult = $roomsStmt->get_result();

    while($room = $roomsResult->fetch_object()){
      echo "<option value='" . $room->room_ID . "'>" . $room->room_ID . " (" . $room->location . ")" . "</option>";
    }
    $roomsStmt->close();
    ?>
  </select><br><br>

  <label for="startTime">Start Time:</label>
  <input type="datetime-local" name="startTime" required><br><br>

  <label for="endTime">End Time:</label>
  <input type="datetime-local" name="endTime" required><br><br>

  <input type="hidden" name="course_ID" <?php echo 'value="' . $course_ID . '"'?>>
  <input type="hidden" name="bookingUser" <?php echo 'value="' . $bookingUser . '"'?>>

  <input type="submit" value="Create Booking">
</form>





</body>
</html>
