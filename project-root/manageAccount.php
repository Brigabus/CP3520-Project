<?php
session_start();

if(empty($_SESSION['email']) || empty($_SESSION['role'])){
  print("Access to database denied. Please ");
  echo '<a href="index.php">Log in</a>';
  exit();
}else{
  $email = $_SESSION['email'];
  $role = $_SESSION['role'];
  $userID = $_SESSION['userID'];
}

$servername = "localhost";
$username = "cp3520_user";
$password = "projectpass";
$dbname = "CP3520_04";

if($role === 'Administrator'){
  $table = 'administrators';
}else{
  $table = 'instructors';
}

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$accountInfo = $result->fetch_object();

$firstName = $accountInfo->firstName;
$lastName = $accountInfo->lastName;
$password = $accountInfo->password;


?>

<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <title>Change Password</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Manage account</h1>
<hr>
<a href="landing.php">back</a>

<h2>Change Password for <?php echo $firstName . " " . $lastName ?>:</h2>

<?php
if(isset($_GET['msg'])){
  echo $_GET['msg'];
}
?>

<form action="updatePassword.php" method="POST">

  <label for="oldPass">Old Password:</label>
  <input type="text" name="oldPass" required><br><br>

  <label for="newPass">New Password:</label>
  <input type="text" name="newPass" required><br><br>

  <input type="hidden" name="userEmail" <?php echo 'value="' . $email . '">'?>
  <input type="hidden" name="role" <?php echo 'value="' . $role . '">'?>
  <input type="submit" value="Update Password">
</form>

</body>
</html>
