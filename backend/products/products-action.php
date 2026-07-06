<?php
include("../config/config.php");

if(isset($_POST['product-submit']))
{
$category_id= $_POST['category_id'];
$brand_id = $_POST['brand_id'];
 $name = $_POST['name'];
 $short_description = $_POST['short_description'];
 $long_description = $_POST['long_description'];
 $stock = 'Available';
 $status = 'Active'; 
 $price =  $_POST['price'];
 $mrp =  $_POST['mrp'];                
 $created = date('Y-m-d H:i:s');

 $image = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    
    $uploadPath = "../assets/images/" . $image;

    move_uploaded_file($tmpName, $uploadPath);



 
  $query = $conn->prepare("INSERT INTO products(`category_id`,`brand_id`,`name`,`short_description`,`long_description`,`stock`,`status`,`price`,`mrp`,`created`,`image`) VALUES (?,?,?,?,?,?,?,?,?,?,?)");

    $result = $query->execute([$category_id,$brand_id,$name,$short_description,$long_description,$stock,$status,$price,$mrp,$created,$image]);

   if($result){
    
    $_SESSION['success'] = "Add Successful!";
    header("Location:index.php");
    exit;
   }else{
    $_SESSION['error'] = "Operation failed";
    header("Location:create.php");
    exit;
   }
}elseif(isset($_POST['product-update'])){
    $id = $_POST['id'];
    $category_id= $_POST['category_id'];
$brand_id = $_POST['brand_id'];
 $name = $_POST['name'];
 $short_description = $_POST['short_description'];
 $long_description = $_POST['long_description'];
 $stock = 'Available';
 $status = 'Active';  
  $price = $_POST['price'];
   $mrp = $_POST['mrp'];               
 $updated = date('Y-m-d H:i:s');



$image = $_FILES['image']['name'];

if(!empty($image)){
    $tmpName = $_FILES['image']['tmp_name'];
    $uploadPath = "../assets/images/" . $image;

    move_uploaded_file($tmpName, $uploadPath);
} else {
    $image = $_POST['old_image']; // old image use hogi
}



    $query = $conn->prepare("
        UPDATE products SET
        category_id =?,
        brand_id =?,
        name = ?,
        short_description =?,
        long_description =?,
        stock =?,
        status =?,
        price =?,
        mrp =?,
        updated =?,
        image = ?
        WHERE id = ?
    ");

    $result = $query->execute([$category_id,$brand_id,$name,$short_description,$long_description,$stock,$status,$price,$mrp,$updated,$image,$id]);


    if($result){
        $_SESSION['success'] = "Updated Successfully!";
        header("Location:index.php");
        exit;
    }else{
        $_SESSION['error'] = "Operation failed";
        header("Location:edit.php?id=".$id);
        exit;
    }
}


?>
