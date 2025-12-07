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

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $newFirstName = $_POST['newFirstName'];
  $newLastName = $_POST['newLastName'];
  $newEmail = $_POST['newEmail'];
  $newPass = $_POST['newPass'];

  $currentEmail = $_POST['currentEmail'];
  $currentRole = $_POST['currentRole'];

  if($currentRole === 'Administrator'){
    $table = 'administrators';
  }else{
    $table = 'instructors';
  }

  $stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
  $stmt->bind_param("s", $currentEmail);
  $stmt->execute();
  $query = $stmt->get_result();
  $userInfo = $query->fetch_object();
  $stmt->close();

  $oldUserEmail = $userInfo->email;
  $oldUserFirstName = $userInfo->firstName;
  $oldUserLastName = $userInfo->lastName;
  $oldUserPassword = $userInfo->password;
  $oldUserRole = $currentRole;


  if($newFirstName === ""){
      $newFirstName = $oldUserFirstName;
  }
  if($newLastName === ""){
    $newLastName = $oldUserLastName;
  }
  if($newEmail === ""){
    $newEmail = $oldUserEmail;
  }
  if($newPass === ""){
    $newPass = $oldUserPassword;
  }


  $update = $conn->prepare("UPDATE $table
                                    SET firstName = ?,
                                        lastName = ?,
                                        email = ?,
                                        password = ?
                                    WHERE email = ?;");


  $update->bind_param("sssss", $newFirstName, $newLastName, $newEmail, $newPass, $currentEmail);
  $update->execute();
  header("Location: userAccounts.php?msg=User+updated.");
} else {
  header("Location: userAccounts.php?msg=Error+updating+user.");
}

$conn->close();
?>
