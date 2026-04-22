<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($res);

if($product && $product['image']){
      $image_path = "../uploads/" . $product['image'];
            if(file_exists($image_path)){
    unlink($image_path);
  }
}

$sql = "DELETE FROM products WHERE id='$id'";
mysqli_query($conn, $sql);

header("Location: products.php");
exit;
?>
