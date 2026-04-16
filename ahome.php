<!DOCTYPE html>
<?php
session_start();
if (!isset($_SESSION['ausername']) || !isset($_SESSION['apassword'])) {
    header("location:alogout.php");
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
        <li><a href="ahome.php">Home</a></li>
        <li><a href="addeng.php">Add Engineer</a></li>
        <li><a href="vieweng.php">View Engineer</a></li>
        <li><a href="addsit.php">Site</a></li>
        <li><a href="alogout.php">Logout</a></li>
    </ul>
    
    <div class="container" style="width: 80%">
        <h1>Site Visit List</h1>
        <table id="customers">
            <tr>
                <th>Slno</th>
                <th>Engineer Name</th>
                <th>Engineer Phone</th>
                <th>Site Name</th>
                <th>Date & Time</th>
                <th>Report</th>
                <th>Action</th>
            </tr>
            <?php
            include 'dbconfig.php';
            
            $sql = "SELECT visits.id, engineer.name as engname, engineer.phno, sites.name as sitename, visits.datetime, visits.report 
                    FROM visits 
                    JOIN sites ON visits.siteid = sites.id
                    JOIN engineer ON visits.engid = engineer.phno";
            $result = $conn->query($sql);
            $slno=0;
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $slno++;
                    echo "<tr>
                            <td>" . $slno. "</td>
                            <td>" . $row["engname"] . "</td>
                            <td>" . $row["phno"] . "</td>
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
                echo "<tr><td colspan='7'>No site visits found</td></tr>";
            }
            
            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
