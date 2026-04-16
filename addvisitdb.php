<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addvisit'])) {
    $siteid = $_POST['siteid'];
    $report = $_POST['report'];
    session_start();
    $engid = $_SESSION['username']; // Assuming the session username is the engineer's identifier
    $datetime = date("Y-m-d H:i:s");

    include 'dbconfig.php';

    $sql = "INSERT INTO visits (engid, siteid, datetime, report) VALUES ('$engid', '$siteid', '$datetime', '$report')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Site Visit Added Successfully')</script>";
        echo "<meta http-equiv='refresh' content='0;uhome.php'/>";
    } else {
        echo "<script>alert('Failed to Add Site Visit')</script>";
        echo "<meta http-equiv='refresh' content='0;uhome.php'/>";
    }

    $conn->close();
}
?>
