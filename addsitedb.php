<?php
if (isset($_POST['add'])) {
    $name = $_POST['name'];

    include 'dbconfig.php'; // Make sure to include your database connection script

    $sql = "INSERT INTO sites (name) VALUES ('$name')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Site Added Successfully')</script>";
        echo "<meta http-equiv='refresh' content='0;addsit.php'/>";
    } else {
        echo "<script>alert('Failed to Add Site')</script>";
        echo "<meta http-equiv='refresh' content='0;addsit.php'/>";
    }

    mysqli_close($conn);
} else {
    header("location:addsit.php");
}
?>
