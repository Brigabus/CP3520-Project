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
  $email = $_POST['email'];
  $passInput = $_POST['password'];

  if($role === 'Administrator'){
    $table = 'administrators';
  }else{
    $table = 'instructors';
  }

$stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
  $stmt->bind_param("s",$email);
  $stmt->execute();
  $result = $stmt->get_result();

  if($result->num_rows === 1){
    $row = $result->fetch_assoc();

    //We'd typically use a hashing function here to check the password, but since the passwords for this project
    //Are plaintext, we'll just check it as is.
    if($passInput === $row['password']){
      $_SESSION['role'] = $role;
      $_SESSION['email'] = $email;
      $_SESSION['table'] = $table;
      header("Location: landing.php");
      exit();
    }else{
      header("Location: index.php?lomsg=Incorrect+password");
    }
  }else{
    header("Location: index.php?lomsg=Login+failed:+Invalid+email+or+role");
  }

  $stmt->close();
  $conn->close();
  ?>
