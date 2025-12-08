<!doctype html>
<html class="no-js" lang="">

<head>
  <meta charset="utf-8">
  <title>Room Booking System - Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  
  <h1>Room Booking System</h1>

  <?php
  if(isset($_GET['lomsg'])){
    echo $_GET['lomsg'];
  }
  ?>

  
  <h2>Login</h2>
  <form action="login.php" method = "POST">
    <label for="role">Role:</label>
    <select name="role" id="role">
      <option value="Instructor">Instructor</option>
      <option value="Administrator">Administrator</option>
    </select><br><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required><br><br>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required><br><br>

    <input type="submit" value="login">
  </form>
  

</body>
</html>
