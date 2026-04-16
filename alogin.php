<?php
if(isset($_POST['login']))
{
   $username=$_POST['name'];
   $password=$_POST['pass'];
   include 'dbconfig.php';
   $sql="SELECT * FROM `admin` WHERE `username`='$username' AND `password`='$password'";
   $result=$conn->query($sql);
   if($result->num_rows>0)
   {
       while ($row=$result->fetch_assoc())
       {
           session_start();
           $_SESSION['ausername']=$username;
           $_SESSION['apassword']=$password;
            echo "<meta http-equiv='refresh' content='0;ahome.php'/>"; 
       }
   }
 else {
       echo "<script>alert('Username or Password Mismatch')</script>";
       echo "<meta http-equiv='refresh' content='0;admin.php'/>"; 
   }
}
else{
   header("location:index.php"); 
}
?>
