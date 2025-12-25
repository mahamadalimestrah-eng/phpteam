<?php
session_start();
include '../connect.php';
include 'AdminFunctions.php';

$admin_name = $_SESSION["username"];

// Get admin id
$queryAdmin = "SELECT * FROM users WHERE username='$admin_name'";
$resultAdmin = mysqli_query($conn, $queryAdmin);
if ($rowAdmin = mysqli_fetch_assoc($resultAdmin)) {
    $admin_id = $rowAdmin["Admin_id"];
}

// Get product info for editing
if (isset($_POST["edit"])) {
    $product_id = $_POST["edit"];

    $productQuery = "SELECT * FROM product WHERE Product_id='$product_id' AND Admin_id='$admin_id'";
    $productResult = mysqli_query($conn, $productQuery);
    $product = mysqli_fetch_assoc($productResult);

    echo "
    <div class='modalBox'>
        <h2>Update Product</h2>
        <form action='' method='post' enctype='multipart/form-data'>
            <input type='hidden' name='product_id' value='{$product['product_id']}'>
            
            <input type='text' class='in' name='producttype' value='{$product['type']}' placeholder='Type'>
            <input type='number' class='in' name='productprice' value='{$product['price']}' placeholder='Price'>
            <input type='number' class='in' name='productquantity' value='{$product['quantity']}' placeholder='Quantity'>
            
            <label>Current Image:</label><br>";
            if(!empty($product['img'])){
                echo "<img src='gymimage/{$product['img']}' alt='Product Image' width='100' style='margin-bottom:10px;'><br>";
            }
    echo "
            <input type='file' class='in' name='productimg' placeholder='Select Image'>
            
            <button type='submit' class='modal-href' name='update'>Update</button>
        </form>
    </div>";
}

// Handle update
if (isset($_POST["update"])) {
    $product_id = $_POST['product_id'];
    $type = $_POST['producttype'];
    $price = $_POST['productprice'];
    $quantity = $_POST['productquantity'];

    // Handle image upload if new image is provided
    if(isset($_FILES['productimg']) && $_FILES['productimg']['size'] > 0){
        $img = $_FILES['productimg']['name'];
        $imgtmp = $_FILES['productimg']['tmp_name'];
        move_uploaded_file($imgtmp, "gymimage/$img");
        $queryUpdate = "UPDATE product SET
                        type='$type',
                        price='$price',
                        quantity='$quantity',
                        img='$img'
                        WHERE Product_id='$product_id' AND Admin_id='$admin_id'";
    } else {
        $queryUpdate = "UPDATE product SET
                        type='$type',
                        price='$price',
                        quantity='$quantity'
                        WHERE Product_id='$product_id' AND Admin_id='$admin_id'";
    }

    mysqli_query($conn, $queryUpdate);
    header("Location: admindashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Product</title>
<link rel="stylesheet" href="updatestyle.css">
</head>
<body>
</body>
</html>
