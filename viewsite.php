<!DOCTYPE html>
<?php
session_start();
if (!isset($_SESSION['username']) || !isset($_SESSION['password'])) {
    header("location:ulogout.php");
    exit();
}
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 align="center">Engineer Site Visiting Tracker</h1>
    <ul>
        <li><a href="uhome.php">Home</a></li>
        <li><a class="active" href="viewsite.php">View Site Visits</a></li>
        <li><a href="ulogout.php">Logout</a></li>
    </ul>
    
    <div class="container" style="width: 80%">
        <h1>Site Visit List</h1>
        <table id="customers">
            <tr>
                <th>ID</th>
                <th>Engineer Name</th>
                <th>Site Name</th>
                <th>Date & Time</th>
                <th>Report</th>
                <th>Action</th>
            </tr>
            <?php
            include 'dbconfig.php';
            
            $engid = $_SESSION['username']; // Assuming username is the engineer's ID
            
            $sql = "SELECT visits.id, engineer.name as engname, sites.name as sitename, visits.datetime, visits.report 
                    FROM visits 
                    JOIN sites ON visits.siteid = sites.id
                    JOIN engineer ON visits.engid = engineer.phno
                    WHERE visits.engid = '$engid'";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id"] . "</td>
                            <td>" . $row["engname"] . "</td>
                            <td>" . $row["sitename"] . "</td>
                            <td>" . $row["datetime"] . "</td>
                            <td>" . $row["report"] . "</td>
                            <td>
                                <form action='deletevisit.php' method='POST' style='display:inline;'>
                                    <input type='hidden' name='id' value='" . $row["id"] . "' />
                                    <button type='submit' onclick=\"return confirm('Are you sure you want to delete this visit?');\">Delete</button>
                                </form>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No site visits found</td></tr>";
            }
            
            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
