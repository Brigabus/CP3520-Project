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

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['deleteEmail'])) {

$email = $_POST['deleteEmail'];
$role  = $_POST['deleteRole'];

  if($role === 'Administrator'){
    $table = 'administrators';
  }else{
    $table = 'instructors';
  }


  if($role === 'Administrator'){
    $stmt = $conn->prepare("SELECT admin_ID FROM administrators WHERE email = ?");
  } else {
    $stmt = $conn->prepare("SELECT instructor_ID FROM instructors WHERE email = ?");
  }
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $res = $stmt->get_result();
  $user = $res->fetch_object();
  $stmt->close();

if($role === "Administrator"){
  $userID = $user->admin_ID;
} else{
  $userID = $user->instructor_ID;
}

  // Check for dependent records
  if($role === 'Administrator'){
    $check = $conn->prepare("SELECT COUNT(*) AS cnt FROM bookingDecision WHERE admin_ID = ?");
  } else {
    $check = $conn->prepare("SELECT COUNT(*) AS cnt FROM bookings WHERE instructor_ID = ?");
  }
  $check->bind_param("i", $userID);
  $check->execute();
  $resCheck = $check->get_result();
  $hasDependencies = $resCheck->fetch_object()->cnt;
  $check->close();

  if($hasDependencies > 0){
    die("Cannot delete user. They have existing dependent records.<br><a href='userAccounts.php'>Back</a>");
  }

  // Delete user
  $del = $conn->prepare("DELETE FROM $table WHERE email = ?");
  $del->bind_param("s", $email);
  if($del->execute()){
    header("Location: userAccounts.php?msg=User+deleted+successfully");
  } else {
    die("Error deleting user: " . $del->error);
  }
  $del->close();
}

$conn->close();
?>
