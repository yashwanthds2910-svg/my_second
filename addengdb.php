<?php
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $phno = $_POST['phno'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    include 'dbconfig.php';
    $sql = "INSERT INTO engineer (name, phno, email, pass) VALUES ('$name', '$phno', '$email', '$pass')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Engineer Added Successfully')</script>";
        echo "<meta http-equiv='refresh' content='0;vieweng.php'/>";
    } else {
        echo "<script>alert('Failed to Add Engineer')</script>";
        echo "<meta http-equiv='refresh' content='0;addeng.php'/>";
    }

    $conn->close();
} else {
    header("location:addeng.php");
}
?>
