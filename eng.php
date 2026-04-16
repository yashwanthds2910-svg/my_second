<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <h1 align="center">Engineer site visiting Tracker</h1> 

<ul>
    <li><a class="active" href="index.php">Home</a></li>
  <li><a href="admin.php">Admin</a></li>
  <li><a href="eng.php">Engineer</a></li>
</ul>

        <form action="ulogin.php" method="POST">
  <div class="container">
    <h1>Engineer Login</h1>
    <hr>

    <label for="email"><b>User name</b></label>
    <input type="text" placeholder="Enter Phone" name="name" id="email" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="pass" id="psw" required>

    <button type="submit" class="registerbtn" name="login">LOGIN</button>
  </div>

</form>


</body>
</html>


