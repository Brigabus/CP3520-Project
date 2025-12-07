<?php
session_start();

if(empty($_SESSION['email']) || empty($_SESSION['role'])){
  print("Access to database denied. Please ");
  echo '<a href="index.php">Log in</a>';
  exit();
}else{
  $email = $_SESSION['email'];
  $role = $_SESSION['role'];
}

$servername = "localhost";
$username = "cp3520_user";
$password = "projectpass";
$dbname = "CP3520_04";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT
            b.booking_ID,
            b.startTime,
            b.endTime,
            c.name AS courseName,
            r.room_ID,
            r.location,
            i.firstName,
            i.lastName
        FROM bookings b
        JOIN courses c ON b.course_ID = c.course_ID
        JOIN rooms r ON b.room_ID = r.room_ID
        JOIN instructors i ON b.instructor_ID = i.instructor_ID
        WHERE b.status = 'accepted'
        ORDER BY b.startTime ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Current Bookings</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<form action="logout.php" method="post">
  <button type="submit" style="position: absolute; right: 20px; top: 20px;">Logout</button>
</form>

<hr>
<h1>Current Bookings:</h1>


<?php
if(isset($_GET['nbmsg'])){
  echo $_GET['nbmsg'];
}
?>


<style>
  a {
    margin-right: 15px;
  }
  table td, table th {
    padding: 5px;
  }
</style>
<br>
<a href="landing.php">back</a>
<?php
if($role === 'Instructor'){
  echo '<a href="myBookings.php">My Bookings</a>';
}
?>
<?php
if($role === 'Administrator'){
  echo '<a href="newBooking3.php">Create Booking</a>';
  echo '<a href="allBookings.php">Admin Bookings View</a>';
}else{
  echo '<a href="newBooking.php">Create Booking</a>';
}
?>

<table border="1">
  <tr>
    <th>ID</th>
    <th>Instructor</th>
    <th>Course</th>
    <th>Room</th>
    <th>Location</th>
    <th>Start Time</th>
    <th>End Time</th>
  </tr>

  <?php while($row = $result->fetch_object()){
    echo '<tr>';
      echo '<td>' . $row->booking_ID . '</td>';
      echo '<td>' . $row->firstName . " " . $row->lastName . '</td>';
      echo '<td>' . $row->courseName . '</td>';
      echo '<td>' . $row->room_ID . '</td>';
      echo '<td>' . $row->location . '</td>';
      echo '<td>' . $row->startTime . '</td>';
      echo '<td>' . $row->endTime . '</td>';
    echo '</tr>';
  };
  $conn->close();
  ?>

</table>



</body>
</html>
