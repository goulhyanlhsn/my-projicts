<?php
include 'auth.php';
include 'db.php';

if(isset($_POST['add'])){

  $name     = $_POST['name'];
  $price   = $_POST['price'];
  $category= $_POST['category'];

  $image = null;
  if(!empty($_FILES['image']['name'])){
    $image = time()."_".$_FILES['image']['name'];
    move_uploaded_file(
      $_FILES['image']['tmp_name'],
      dirname(__DIR__)."/uploads/".$image
    );
  }

  mysqli_query($conn,
    "INSERT INTO products(name,price,category,image)
     VALUES('$name','$price','$category','$image')"
  );

  header("Location: products.php");
  exit;
}
