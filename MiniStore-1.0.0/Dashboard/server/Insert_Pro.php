<?php
include 'connection.php';

$name=$_POST['pro_name'];
$price=$_POST['pro_price'];
// $qty=$_POST['pro_qty'];
$cat_id=$_POST['cat_id'];
$label=$_POST['pro_label'];
$sta=1;
$dated=date('Y-m-d');

$target_dir = "../../images/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]); 
$file_name = basename($_FILES["fileToUpload"]["name"]); 
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
if (file_exists($target_file)) {
echo "Sorry, file already exists.";
$uploadOk = 0;
}
if ($_FILES["fileToUpload"]["size"] > 500000) {
 echo "Sorry, your file is too large.";
$uploadOk = 0;
}
// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {
 echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
 $uploadOk = 0;
}
// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
 echo "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {
 if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO tbl_products (name ,price ,label, created,img,sta) VALUES 
        ( '$name','$price','$label','$dated','$file_name','$sta')";

    if (mysqli_query($conn, $sql)) {
        
        header('location:'.'Product.php');
    } else {
        echo "Error: " .$sql. "<br>" .mysqli_error($conn);
    }
    //  echo "The file ". htmlspecialchars( basename( $_FILES["fileToUpload"]["name"])). " has been uploaded.";
    } else {
 echo "Sorry, there was an error uploading your file.";
 }
}




?>