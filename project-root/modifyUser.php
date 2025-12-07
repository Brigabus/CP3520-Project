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

if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['userToUpdate'])){
  $userToUpdate = $_POST['userToUpdate'];
  $userRole = $_POST['userRole'];

  if($userRole === 'Administrator'){
    $table = 'administrators';
  }else{
    $table = 'instructors';
  }

  $stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
  $stmt->bind_param("s", $userToUpdate);
  $stmt->execute();
  $query = $stmt->get_result();
  $userInfo = $query->fetch_object();
  $stmt->close();

  $oldUserEmail = $userInfo->email;
  $oldUserFirstName = $userInfo->firstName;
  $oldUserLastName = $userInfo->lastName;
  $oldUserRole = $userRole;
}
?>

<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <title>Modify User</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>Update User</h1>
<a href="userAccounts.php">cancel</a><br>

<?php
if(isset($_GET['msg'])){
  echo $_GET['msg'];
}
?>

<hr>
<?php echo "<h2> Make changes to User " . $oldUserFirstName . " " . $oldUserLastName . "</h2>";?>
<form method="POST" action="updateUser.php">
  <label for="newFirstName">First Name <?php echo "(Currently " . $oldUserFirstName . ")"?>:</label>
  <input type="text" name="newFirstName"><br>
  <label for="newLastName">Last Name <?php echo "(Currently " . $oldUserLastName . ")"?>:</label>
  <input type="text" name="newLastName"><br><br>

  <label for="newEmail">Email Address <?php echo "(Currently " . $oldUserEmail . ")"?>:</label>
  <input type="email" name="newEmail"><br><br>


  <label for="newPass">Change Password:</label>
  <input type="text" name="newPass"><br><br>

  <input type="hidden" name="currentEmail" <?php echo 'value="' . $oldUserEmail . '">';?>
  <input type="hidden" name="currentRole" <?php echo 'value="' . $oldUserRole . '">';?>

  <input type="submit" value="Update User Account">
</form><br><br>

<form method="POST" action="deleteUser.php" onsubmit="return confirm('Are you sure you want to delete this user account?');">
  <input type="hidden" name="deleteEmail" value="<?php echo $oldUserEmail; ?>">
  <input type="hidden" name="deleteRole" value="<?php echo $oldUserRole; ?>">
  <input type="submit" value="Delete User">
</form>




</body>
</html>
