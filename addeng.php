<!DOCTYPE html>
<?php
session_start();
if(!isset($_SESSION['ausername']) || !isset($_SESSION['apassword'])) {
    header("location:alogout.php"); 
    exit();
}
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 align="center">Engineer site visiting Tracker</h1> 
    <ul>
        <li><a href="ahome.php">Home</a></li>
        <li><a class="active" href="addeng.php">Add Engineer</a></li>
        <li><a href="vieweng.php">View Engineer</a></li>
        <li><a href="addsit.php">Site</a></li>
        <li><a href="alogout.php">Logout</a></li>
    </ul>
    
    <form action="addengdb.php" method="POST">
        <div class="container">
            <h1>Add Engineer</h1>
            <hr>

            <label for="name"><b>Name</b></label>
            <input type="text" placeholder="Enter Name" name="name" id="name" required>

            <label for="phno"><b>Phone Number</b></label>
            <input type="text" placeholder="Enter Phone Number" name="phno" id="phno" required>

            <label for="email"><b>Email</b></label>
            <input type="email" placeholder="Enter Email" name="email" id="email" required>

            <label for="pass"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="pass" id="pass" required>

            <button type="submit" class="registerbtn" name="add">Add Engineer</button>
        </div>
    </form>  
</body>
</html>
