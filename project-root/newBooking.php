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

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['adminInst_ID'])){
  $adminInst_ID = $_POST['adminInst_ID'];
  $instructorOverride = $conn->prepare("SELECT * FROM instructors WHERE instructor_ID = ?");
  $instructorOverride->bind_param("i", $adminInst_ID);
  $instructorOverride->execute();
  $res = $instructorOverride->get_result();
  $row = $res->fetch_object();
  $firstName = $row->firstName;
  $lastName = $row->lastName;
  $bookingUser = $row->instructor_ID;
}

if($_SESSION['role'] === "Instructor"){
  $bookingUser = $userID;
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
<h2> <?php echo $firstName . ' ' . $lastName; ?></h2>
<a href="bookings.php">back</a>
<hr>

<h2>Create booking for which course?</h2>
<form method="POST" action="newBooking2.php">
  <select name="course_ID" required>
    <?php
    $courses = $conn->prepare("SELECT course_ID, name FROM courses WHERE instructor_ID = ?");
    $courses->bind_param("i", $bookingUser);
    $courses->execute();
    $result = $courses->get_result();
    while($row = $result->fetch_object()){
      echo "<option value='" . $row->course_ID . "'>" . $row->name  . " " . $row->course_ID . "</option>";
    }
    $courses->close();
    ?>
  </select>

  <input type="hidden" name="newBooking" value="true">
  <input type="hidden" name="bookingUser" <?php echo 'value="' . $bookingUser . '">';?>

  <input type="submit" value="Create a booking for this course">
</form>





</body>
</html>
