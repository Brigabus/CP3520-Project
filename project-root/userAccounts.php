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

$stmt = $conn->prepare("
                              SELECT firstName, lastName, email, password, 'Administrator' AS role
                              FROM administrators
                              UNION ALL
                              SELECT firstName, lastName, email, password, 'Instructor' AS role
                              FROM instructors;
");

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>View User Accounts</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body style="background-image: url(../images/bg_admin.gif); background-repeat: repeat;">

<h1>All Users</h1>
<?php
if(isset($_GET['cnmsg'])){
  echo '<h3>' . $_GET['cnmsg'] . '</h3>';
}
?><br>

<a href="logout.php" style="position: absolute; right: 20px; top: 20px; background: #4a8fc7; color: white;">Logout</a>

<style>
  table td, table th {
    padding: 5px;
  }
</style>

<a href="adminActions.php">Back</a><br>

<table border="1">
  <tr>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Administrative</th>

  </tr>

  <?php while($row = $result->fetch_object()){
    echo '<tr>';
    echo '<td>' . $row->firstName . " " . $row->lastName . '</td>';
    echo '<td>' . $row->email . '</td>';
    echo '<td>' . $row->role . '</td>';
    echo '<td>
            <form method="POST" action="modifyUser.php">
                <input type="hidden" name="userToUpdate" value="' . $row->email . '">
                <input type="hidden" name="userRole" value="' . $row->role . '">
                <input type="submit" value="Manage User Account">
            </form>
          </td>';
    echo '</tr>';
  };
  $conn->close();
  ?>

</table>



</body>
</html>
