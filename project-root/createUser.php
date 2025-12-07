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

  $firstName = $_POST['firstName'];
  $lastName = $_POST['lastName'];
  $email = $_POST['emailReg'];
  $password = $_POST['passReg'];
  $role = $_POST['role'];

  if($role === 'admin'){
    $table = 'administrators';
  }else{
    $table = 'instructors';
  }

  $stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if($result->num_rows > 0){
    $stmt->close();
    $conn->close();
    header("Location: newUser.php?msg=Email+already+exists.");
    exit();
  }

  $stmt = $conn->prepare("INSERT INTO $table (firstName, lastName, email, password) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $firstName, $lastName, $email, $password);
  if($stmt->execute()){
    $stmt->close();
    $conn->close();
    header("Location: newUser.php?msg=Account+created+successfully");
    exit();
  }else{
    $stmt->close();
    $conn->close();
    header("Location: newUser.php?msg=Error+creating+account");
    exit();
  }
?>

