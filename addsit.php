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
    <header><h1>Brew Heaven Coffee Shop - View Sites</h1></header>
    <ul>
        <li><a href="ahome.php">Home</a></li>
        <li><a href="addeng.php">Add Engineer</a></li>
        <li><a href="vieweng.php">View Engineer</a></li>
        <li><a href="addsit.php">Add Site</a></li>
        <li><a href="alogout.php">Logout</a></li>
    </ul>
    
     <form action="addsitedb.php" method="POST">
        <div class="container">
            <h1>Add Site</h1>
            <hr>

            <label for="name"><b>Site Name</b></label>
            <input type="text" placeholder="Enter Site Name" name="name" id="name" required>

            <button type="submit" class="registerbtn" name="add">Add Site</button>
        </div>
    </form>  
    
    <div class="container" style="width: 80%">
        <h1>Site List</h1>
        <table id="customers">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Action</th>
            </tr>
<?php
include 'dbconfig.php';

$sql = "SELECT * FROM sites";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["name"] . "</td>
                <td>
                    <form action='deletesite.php' method='POST' style='display:inline;'>
                        <input type='hidden' name='id' value='" . $row["id"] . "' />
                        <button type='submit' onclick=\"return confirm('Are you sure you want to delete this site?');\">Delete</button>
                    </form>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No sites found</td></tr>";
}

$conn->close();
?>

        </table>
    </div>
</body>
</html>
