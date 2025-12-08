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
?>

<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <title>Create New Room</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-image: url(../images/bg_admin.gif); background-repeat: repeat;">
<h1>Create New Room</h1>
<br>
<a href="bookableRooms.php">Back</a><br>

<?php
if(isset($_GET['msg'])){
  echo $_GET['msg'];
}
?>



<form method="POST" action="createRoom.php">
  <label for="roomID">Room ID:</label>
  <input type="number" name="roomID" style="width: 60px;" required><br>

  <label for="roomLoc">Location:</label>
  <select name="roomLoc" id="roomLoc">
    <option value="Ridge Road">Ridge Road</option>
    <option value="Marine Institute">Marine Institute</option>
    <option value="Prince Phillip">Prince Phillip Drive</option>
  </select><br>

  <label for="roomTech">Available Technology</label>
  <select name="roomTech" id="roomTech">
    <?php
    $techs = $conn->query("SELECT * FROM technologies");
    while($row = $techs->fetch_object()){
      echo "<option value='" . $row->tech_ID . "'>" . $row->name . "</option>";
    }
    ?>
  </select><br>

  <label for="roomCap">Room Capacity:</label>
  <input type="numer" name="roomCap" style="width: 60px;" required><br>

  <input type="submit" value="Create Room">

</form>





</body>
</html>
