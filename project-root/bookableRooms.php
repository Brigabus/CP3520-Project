<?php
session_start();

if (empty($_SESSION['email']) || empty($_SESSION['role'])) {
  print("Access to database denied. Please ");
  echo '<a href="index.php">Log in</a>';
  exit();
} else {
  $email = $_SESSION['email'];
  $role = $_SESSION['role'];
  $table = $_SESSION['table'];
}

$servername = "localhost";
$username = "cp3520_user";
$password = "projectpass";
$dbname = "CP3520_04";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection Failed: " . $conn->connect_error);
}

$filterMessage = "";

if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['techFilter'])){
  $techFilter = $_POST['techFilter'];
  $techs = $conn->query("SELECT * FROM technologies");
  $filterMessage = "Showing rooms with " . $techs->fetch_object()->name . "...";
  $techs->close();
  $sql = "
    SELECT
        r.room_ID,
        r.location,
        t.name AS techName,
        r.capacity,
        GROUP_CONCAT(c.name SEPARATOR \", \") AS possibleCourses
    FROM rooms r
    JOIN technologies t
        ON r.availableTech = t.tech_ID
    LEFT JOIN courses c
        ON r.availableTech = c.requiredTech
    WHERE r.availableTech = $techFilter
    GROUP BY
        r.room_ID,
        r.location,
        t.name,
        r.capacity
";
}elseif($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['capFilter'])){
  $capFilter = $_POST['capFilter'];
  $filterOP = $_POST['filterOP'];
  $filterMessage = "Showing rooms with Capacity " . $filterOP . " " . $capFilter . "...";
  $sql = "
    SELECT
        r.room_ID,
        r.location,
        t.name AS techName,
        r.capacity,
        GROUP_CONCAT(c.name SEPARATOR \", \") AS possibleCourses
    FROM rooms r
    JOIN technologies t
        ON r.availableTech = t.tech_ID
    LEFT JOIN courses c
        ON r.availableTech = c.requiredTech
    WHERE r.capacity $filterOP $capFilter
    GROUP BY
        r.room_ID,
        r.location,
        t.name,
        r.capacity
";
}else{
  $sql = "
    SELECT
        r.room_ID,
        r.location,
        t.name AS techName,
        r.capacity,
        GROUP_CONCAT(c.name SEPARATOR \", \") AS possibleCourses
    FROM rooms r
    JOIN technologies t
        ON r.availableTech = t.tech_ID
    LEFT JOIN courses c
        ON r.availableTech = c.requiredTech
    GROUP BY
        r.room_ID,
        r.location,
        t.name,
        r.capacity
";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Bookable Rooms</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!--<hr>-->
  <h1>Bookable Rooms:</h1>
<?php
if(isset($_GET['msg'])){
  echo '<h3>' . $_GET['msg'] . '</h3>';
}
?><br>

  <a href="logout.php" style="position: absolute; right: 20px; top: 20px; background: #4a8fc7; color: white;">Logout</a>

  <?php 
  if($filterMessage != ""){
    echo '<h2>' . $filterMessage . '</h2>';
  }
  ?>


  <style>
    table td, table th {
      padding: 5px;
    }
  </style>
  <br>

  <a href="landing.php">Back</a>
  <br>
  <?php
  if($role === 'Administrator'){
    echo '<a href="newBooking3.php">Create Booking</a><br>';
    echo '<a href="newRoom.php">Create Room</a><br>';
    echo '<a href="allBookings.php">View All Bookings</a>';
  }else{
    echo '<a href="newBooking.php">Create Booking</a>';
  }
  ?>
  <br>

  <table border="1">
    <tr>
      <th>Room Number</th>
      <th>Location</th>
      <th>Available Technologies</th>
      <th>Capacity</th>
      <th>Possible Courses</th>
    </tr>

    <?php while($row = $result->fetch_object()){
      echo '<tr>';
      echo '<td>' . $row->room_ID . '</td>';
      echo '<td>' . $row->location . '</td>';
      echo '<td>' . $row->techName . '</td>';
      echo '<td>' . $row->capacity . '</td>';
      echo '<td>' . ($row->possibleCourses ?? '-') . '</td>';

      if($_SESSION['role'] === "Administrator"){
        echo '<td>
              <form method="POST" action="modifyRoom.php">
                  <input type="hidden" name="roomToUpdate" value="' . $row->room_ID . '">
                  <input type="submit" value="Modify Room">
              </form>
            </td>';
      }
      echo '</tr>';
    };
    ?>
  </table><br>

  <h2>Filter by...<br></h2>

  

  <form method="POST" action="bookableRooms.php">
    <label for="techFilter">Available Technology:</label>
    <select name="techFilter" id="techFilter">
      <?php
      $techs = $conn->query("SELECT * FROM technologies");
      while($row = $techs->fetch_object()){
        echo "<option value='" . $row->tech_ID . "'>" . $row->name . "</option>";
      }
      ?>
    </select>
    <input type="submit" value="Show Rooms">
  </form>

  <form method="POST" action="bookableRooms.php">
    <label for="filterOP">Capacity:</label>
    <select name="filterOP" id="filterOP">
      <option value="=">Equal to...</option>
      <option value=">">Greater than...</option>
      <option value="<">Less than...</option>
    </select>
    <input type="number" name="capFilter" style="width: 60px;" required>
    <input type="submit" value="Show Rooms">
  </form>
    
  <br><form method="POST" action="bookableRooms.php">
    <input type="submit" value="Reset Filters">
  </form>


</body>
</html>
<?php $conn->close(); ?>
