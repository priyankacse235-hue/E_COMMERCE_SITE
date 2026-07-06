<?php
include("../config/config.php");

if(isset($_POST['submit']))
{
 $name = $_POST['name'];
 $status = 'Active';
 $created = date('Y-m-d H:i:s');


 
  $query = $conn->prepare("INSERT INTO category(`name`,`status`,`created`) VALUES (?,?,?)");

    $result = $query->execute([$name,$status,$created]);

    $user = $query->fetch(PDO::FETCH_ASSOC);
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
elseif(isset($_POST['updated'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $status = 'Active';
    $updated = date('Y-m-d H:i:s');
    


    $query = $conn->prepare("
        UPDATE category SET
        name = ?,
        status = ?,
        updated = ?
    
        WHERE id = ?
    ");

    $result = $query->execute([$name,$status,$updated,$id]);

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
