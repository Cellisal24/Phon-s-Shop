<?php 
session_start();
include 'connection.php';
$user =$_POST['txtuser'];
$pwd= md5($_POST['txtpwd']);
$sql="select * from tbl_users where user='$user' and pwd='$pwd'";
$result = mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
    $_SESSION['login']=$user;
    header('location:'.'Dashboard.php');
    
}
else
     $errors[] = "Wrong password or username!!!";
    // header('location:'.'../../particles.js-master/demo/index.php');
?>