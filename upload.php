<?php include "config/database.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=isset($_POST["name"])?htmlspecialchars($_POST["name"]):"";
    $category=isset($_POST["category"])?htmlspecialchars($_POST["category"]):"";
    $price=isset($_POST["price"])?htmlspecialchars($_POST["price"]):"";
   $stock = isset($_POST["stock"]) ? htmlspecialchars($_POST["stock"]) : "";
    $description = isset($_POST["description"]) ? htmlspecialchars($_POST["description"]) : "";


$Uploadpath="";
if(isset($_FILES["image"]) && $_FILES["image"]["error"]==UPLOAD_ERR_OK){
   $image=$_FILES["image"];
   $imageName=$image["name"];
   $imageTmpPath=$image["tmp_name"];
   $imageSize=$image["size"];
   $imageExt=strtolower(pathinfo($imageName,PATHINFO_EXTENSION));
   $allowedExt=["jpg","png","jpeg","gif"];

   if(!in_array($imageExt,$allowedExt)){
       die("only JPG, JPEG, PNG and GIF are allowed");
   }
   if($imageSize > 2 * 102 * 1024){
      die("Image size must be less than 2MB");
   }
   $newImageName=uniqid().".".$imageExt;
   $uploadDir="uploads/";
   if(!is_dir($uploadDir)){
    mkdir($uploadDir,077,true);
   }
   $uploadPath=$uploadDir.$newImageName;
   if(!move_uploaded_file($imageTmpPath,$uploadPath)){
       die("Error uploading Image");
   }
}
else{
    die("image is required");
}

try{
    $sql="INSERT INTO products(name,category,price,stock,description,image) VALUES(?,?,?,?,?,?)";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$name,$category,$price,$stock,$description,$uploadPath]);
    header("Location:index.php");
    exit();
}
catch(PDOException $e){
    die("DataBase Error: ".$e->getMessage());
}
}
else{
    die("invalid request.");

}
