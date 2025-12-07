<?php
session_start();

$servername = "localhost";
$username = "cp3520_user";
$password = "projectpass";
$dbname = "CP3520_04";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error){
  die("Connection Failed: " . $conn->connect_error);
}

$role = $_POST['role'];
$oldPass = $_POST['oldPass'];
$newPass = $_POST['newPass'];
$userEmail = $_POST['userEmail'];

if($role === 'Administrator'){
  $table = 'administrators';
}else{
  $table = 'instructors';
}

$stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
$stmt->bind_param("s",$userEmail);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 1){
  $row = $result->fetch_assoc();

  //We'd typically use a hashing function here to check the password, but since the passwords for this project
  //Are plaintext, we'll just check it as is.
  if($oldPass === $row['password']){
    $stmt = $conn->prepare("UPDATE $table SET password = ? WHERE email = ?");
    $stmt->bind_param("ss",$newPass,$userEmail);
    if($stmt->execute()){
      header("Location: manageAccount.php?msg=Password Updated");
    }
    exit();
  }else{
    header("Location: manageAccount.php?msg=Incorrect+password");
  }
}else{
  header("Location: manageAccount.php?msg=Login+failed:+Invalid+email+or+role");
}

$stmt->close();
$conn->close();
?>
