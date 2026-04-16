<?php
if(isset($_POST['login']))
{
   $username=$_POST['name'];
   $password=$_POST['pass'];
   include 'dbconfig.php';
   $sql="SELECT * FROM `engineer` WHERE `phno`='$username' AND `pass`='$password'";
   $result=$conn->query($sql);
   if($result->num_rows>0)
   {
       while ($row=$result->fetch_assoc())
       {
           session_start();
           $_SESSION['username']=$username;
           $_SESSION['password']=$password;
            echo "<meta http-equiv='refresh' content='0;uhome.php'/>"; 
       }
   }
 else {
       echo "<script>alert('Username or Password Mismatch')</script>";
       echo "<meta http-equiv='refresh' content='0;eng.php'/>"; 
   }
}
else{
   header("location:index.php"); 
}
?>
