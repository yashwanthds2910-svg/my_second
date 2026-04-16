<?php
if (isset($_POST['phno'])) {
    $phno = $_POST['phno'];

    include 'dbconfig.php';
    $sql = "DELETE FROM engineer WHERE phno = '$phno'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Engineer Deleted Successfully')</script>";
        echo "<meta http-equiv='refresh' content='0;vieweng.php'/>";
    } else {
        echo "<script>alert('Failed to Delete Engineer')</script>";
        echo "<meta http-equiv='refresh' content='0;vieweng.php'/>";
    }

    $conn->close();
} else {
    header("location:vieweng.php");
}
?>
