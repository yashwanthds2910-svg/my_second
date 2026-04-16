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
        <li><a href="addeng.php">Add Engineer</a></li>
        <li><a class="active" href="vieweng.php">View Engineer</a></li>
        <li><a href="addsit.php">Site</a></li>
        <li><a href="alogout.php">Logout</a></li>
    </ul>
    
    <div class="container" style="width: 80%;">
        <h1>Engineer List</h1>
        <table id="customers">
            <tr>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
<?php
include 'dbconfig.php';

$sql = "SELECT * FROM engineer";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["name"] . "</td>
                <td>" . $row["phno"] . "</td>
                <td>" . $row["email"] . "</td>
                <td>
                    <form action='deleteeng.php' method='POST' style='display:inline;'>
                        <input type='hidden' name='phno' value='" . $row["phno"] . "' />
                        <button type='submit' onclick=\"return confirm('Are you sure you want to delete this engineer?');\">Delete</button>
                    </form>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No engineers found</td></tr>";
}

$conn->close();
?>

        </table>
    </div>
</body>
</html>
