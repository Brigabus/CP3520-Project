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
  <title>Create New User</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-image: url(../images/bg_admin.gif); background-repeat: repeat;">
<h1>Create New Account</h1>
<br>
<a href="adminActions.php">Back</a>

<h2>Specify User Details</h2>

<?php
if(isset($_GET['msg'])){
  echo $_GET['msg'];
}
?>

<form action="createUser.php" method="POST">
  <label for="firstName">First Name:</label>
  <input type="text" name="firstName" required><br><br>

  <label for="lastName">Last Name:</label>
  <input type="text" name="lastName" required><br><br>

  <label for="emailReg">Email:</label>
  <input type="email" name="emailReg" required><br><br>

  <label for="passReg">Password:</label>
  <input type="text" name="passReg" required><br><br>

  <label for="roleReg">Role:</label>
  <select name="role">
    <option  value="instructor">Instructor</option>
    <option value="admin">Administrator</option>
  </select><br><br>

  <input type="submit" value="Create Account">
</form>

</body>
</html>
