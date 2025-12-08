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

$stmt = $conn->prepare("
    SELECT
        b.booking_ID,
        b.status,
        b.startTime,
        b.endTime,
        c.name AS courseName,
        r.room_ID,
        r.location,
        i.firstName AS instructorFirstName,
        i.lastName AS instructorLastName,
        bd.creationTimestamp,
        bd.decisionTimestamp,
        a.firstName AS adminFirstName,
        a.lastName AS adminLastName
    FROM bookings b
    JOIN instructors i ON b.instructor_ID = i.instructor_ID
    JOIN courses c ON b.course_ID = c.course_ID
    JOIN rooms r ON b.room_ID = r.room_ID
    LEFT JOIN bookingDecision bd ON b.booking_ID = bd.booking_ID
    LEFT JOIN administrators a ON bd.admin_ID = a.admin_ID
    ORDER BY b.startTime ASC
");

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Bookings View</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-image: url(../images/bg_admin.gif); background-repeat: repeat;">
<a href="logout.php" style="position: absolute; right: 20px; top: 20px; background: #4a8fc7; color: white;">Logout</a>

<h1>All Bookings</h1>

<?php
if(isset($_GET['cnmsg'])){
  echo '<h3>' . $_GET['cnmsg'] . '</h3>';
}
?><br>

<style>
  table td, table th {
    padding: 5px;
  }
</style>

<a href="bookings.php">Back</a><br>
<a href="newBooking3.php">Create Booking</a><br>

<table border="1">
  <tr>
    <th>ID</th>
    <th>Instructor</th>
    <th>Course</th>
    <th>Room</th>
    <th>Location</th>
    <th>Start Time</th>
    <th>End Time</th>
    <th>Status</th>
    <th>Info</th>
    <th>Administrative</th>

  </tr>

  <?php while($row = $result->fetch_object()){
    echo '<tr>';
    echo '<td>' . $row->booking_ID . '</td>';
    echo '<td>' . $row->instructorFirstName . " " . $row->instructorLastName . '</td>';
    echo '<td>' . $row->courseName . '</td>';
    echo '<td>' . $row->room_ID . '</td>';
    echo '<td>' . $row->location . '</td>';
    echo '<td>' . $row->startTime . '</td>';
    echo '<td>' . $row->endTime . '</td>';
    echo '<td>' . $row->status . '</td>';

    if($row->status === "accepted" || $row->status === "rejected" || $row->status === "complete"){
      echo '<td>' . $row->status . ' by ' . $row->adminFirstName . ' ' . $row->adminLastName . ' at ' . $row->decisionTimestamp . '</td>';
    }else{
      echo '<td>' . ' ' . '</td>';
    }

  echo '<td>';
    if($row->status === "pending"){
      echo'
      <form method="POST" action="acceptBooking.php">
                <input type="hidden" name="accept_booking_ID" value="' . $row->booking_ID . '">
                <input type="submit" value="Accept Booking">
      </form>';
      echo'
      <form method="POST" action="rejectBooking.php">
                <input type="hidden" name="reject_booking_ID" value="' . $row->booking_ID . '">
                <input type="submit" value="Reject Booking">
      </form>';
    }
    if($row->status === "accepted" || $row->status === "pending"){
      echo'
      <form method="POST" action="cancelBooking.php">
                <input type="hidden" name="cancel_booking_ID" value="' . $row->booking_ID . '">
                <input type="submit" value="Cancel Booking">
      </form>';
    }
    echo'
      <form method="POST" action="deleteBooking.php">
                <input type="hidden" name="delete_booking_ID" value="' . $row->booking_ID . '">
                <input type="submit" value="Delete Booking">
      </form>';

    echo '</td>';

    echo '</tr>';
  };
  $conn->close();
  ?>

</table>



</body>
</html>
