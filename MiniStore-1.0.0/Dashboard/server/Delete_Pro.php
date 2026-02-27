<?php
include 'connection.php';
$id = $_GET['id'];
$sql ="update  tbl_products set sta = 0
where id='$id'";
if(mysqli_query($conn,$sql)){
      header('location:'.'Product.php');
}
else{
    echo"Can't Delete record!!";
}

?>