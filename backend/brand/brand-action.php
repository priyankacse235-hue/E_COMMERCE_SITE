<?php
include("../config/config.php");

if(isset($_POST['submit']))
{
 $name = $_POST['name'];
 $status = 'Active';
 $created = date('Y-m-d H:i:s');


 
  $query = $conn->prepare("INSERT INTO brand(`name`,`status`,`created`) VALUES (?,?,?)");

    $result = $query->execute([$name,$status,$created]);

   if($result){
    
    $_SESSION['success'] = "Add Successful!";
    header("Location:index.php");
    exit;
   }else{
    $_SESSION['error'] = "Operation failed";
    header("Location:create.php");
    exit;
   }
}
/* Update code */
elseif(isset($_POST['submit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $status = 'Active';
    $cerated = date('Y-m-d H:i:s');

    $query = $conn->prepare("
        UPDATE brand SET
        name = ?,
        status = ?,
        created = ?
        WHERE id = ?
    ");

    $result = $query->execute([$name,$status,$created,$id]);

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