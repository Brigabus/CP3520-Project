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

if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['roomToUpdate'])){
  $roomToUpdate = $_POST['roomToUpdate'];

  $roomstmt = $conn->prepare("SELECT * FROM rooms WHERE room_ID = ?");
  $roomstmt->bind_param("i", $roomToUpdate);
  $roomstmt->execute();
  $roomquery = $roomstmt->get_result();
  $roomInfo = $roomquery->fetch_object();
  $roomstmt->close();

  $oldRoomID = $roomInfo->room_ID;
  $oldRoomCap = $roomInfo->capacity;
  $oldRoomLoc = $roomInfo->location;
  $oldRoomTech = $roomInfo->availableTech;

  $techStmt = $conn->prepare("SELECT name FROM technologies WHERE tech_ID = ?");
  $techStmt->bind_param("i", $oldRoomTech);
  $techStmt->execute();
  $techResult = $techStmt->get_result();
  $techRow = $techResult->fetch_object();
  $oldRoomTechName = $techRow->name;
  $techStmt->close();
}
?>

<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <title>Modify Room</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Update Room</h1>
<a href="bookableRooms.php">back</a><br>

<?php
if(isset($_GET['msg'])){
  echo $_GET['msg'];
}
?>

<hr>
<?php echo "<h2> Make changes to Room " . $oldRoomID . "</h2>";?>
<form method="POST" action="updateRoom.php">
  <label for="roomLoc">Location <?php echo "(Was " . $oldRoomLoc . ")"?>:</label>
  <select name="roomLoc" id="roomLoc">
    <option value="Ridge Road">Ridge Road</option>
    <option value="Marine Institute">Marine Institute</option>
    <option value="Prince Phillip">Prince Phillip Drive</option>
  </select><br><br>

  <label for="roomTech">Available Technology <?php echo "(Was " . $oldRoomTechName . ")"?>:</label>
  <select name="roomTech" id="roomTech">
    <?php
    $techs = $conn->query("SELECT * FROM technologies");
    while($row = $techs->fetch_object()){
      echo "<option value='" . $row->tech_ID . "'>" . $row->name . "</option>";
    }
    ?>
  </select><br><br>

  <label for="roomCap">Room Capacity <?php echo "(Was " . $oldRoomCap . ")"?>:</label>
  <input type="numer" name="roomCap" style="width: 60px;" required><br><br>

  <input type="hidden" name="roomID" <?php echo 'value="' . $roomToUpdate . '">';?>

  <input type="submit" value="Update Room">

</form>





</body>
</html>
