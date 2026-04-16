<!DOCTYPE html>
<?php
session_start();
if(!isset($_SESSION['username']) || !isset($_SESSION['password'])) {
    header("location:ulogout.php"); 
    exit();
}
include 'dbconfig.php'; // Ensure the database connection is included to fetch the sites
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 align="center">Engineer Site Visiting Tracker</h1> 
    <ul>
        <li><a class="active" href="uhome.php">Home</a></li>
        <li><a href="viewsite.php">View site visit</a></li>
        <li><a href="ulogout.php">Logout</a></li>
    </ul>
    
    <form action="addvisitdb.php" method="POST">
        <div class="container">
            <h1>Add Site Visit</h1>
            <hr>

            <label for="site"><b>Select Site</b></label>
            <select name="siteid" id="site" required>
                <option value="" disabled selected>Select a site</option>
                <?php
                $sql = "SELECT id, name FROM sites";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row["id"] . "'>" . $row["name"] . "</option>";
                    }
                } else {
                    echo "<option value='' disabled>No sites available</option>";
                }
                ?>
            </select>

            <label for="report"><b>Site Visit Report</b></label>
            <textarea name="report" id="report" rows="4" placeholder="Enter site visit report" required></textarea>

            <button type="submit" class="registerbtn" name="addvisit">Add Visit</button>
        </div>
    </form>  
</body>
</html>
