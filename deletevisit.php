<?php
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    include 'dbconfig.php';

    $sql = "DELETE FROM visits WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Site Visit Deleted Successfully')</script>";
        echo "<meta http-equiv='refresh' content='0;viewsite.php'/>";
    } else {
        echo "<script>alert('Failed to Delete Site Visit')</script>";
        echo "<meta http-equiv='refresh' content='0;viewsite.php'/>";
    }

    $conn->close();
} else {
    header("location:viewsite.php");
}
?>
 