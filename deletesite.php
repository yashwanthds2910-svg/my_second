<?php
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    include 'dbconfig.php';

    $sql = "DELETE FROM sites WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Site Deleted Successfully')</script>";
        echo "<meta http-equiv='refresh' content='0;addsit.php'/>";
    } else {
        echo "<script>alert('Failed to Delete Site')</script>";
        echo "<meta http-equiv='refresh' content='0;addsit.php'/>";
    }

    $conn->close();
} else {
    header("location:addsit.php");
}
?>
