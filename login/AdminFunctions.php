<?php
function Search($type,$condition){
    if($type === ''){
        return "<p style='color:red;text-align:center;'>Please Select Section</p>";
    }

    include 'connect.php';

    $query="SELECT t.*,a.username 
            FROM admin a
            JOIN $type t ON a.Admin_id = t.Admin_id
            $condition";

    $sql=mysqli_query($conn,$query);

    if(mysqli_num_rows($sql)== 0){
        return "<p style='color:red;text-align:center;'>No result Found</p>";
    }

    $output = "";

    while($row = mysqli_fetch_assoc($sql)){
if($type=='member'){
    $output .= "
    <div class='memberdisplay'>
        <h3>{$row['fname']}</h3>
        <h3>{$row['lname']}</h3>
        <h3>{$row['age']}</h3>
        <h3>{$row['gender']}</h3>
        <h3>{$row['sub_date']}</h3>
        <h3>{$row['end_date']}</h3>
        <h3>{$row['weight']}</h3>
        <h3>{$row['height']}</h3>
        <h3>{$row['locknb']}</h3>
        <h3>{$row['phonenb']}</h3>
            <form action='' method='post'>
             <input type='hidden' name='currentSection' value='members'>
                <button type='submit' value='{$row['mid']}' name='delete' class='deletebtn'>delete</button>
                <button type='submit' value='{$row['mid']}' name='edit' class='editbtn'>Edit</button>
            </form>
    </div>";
}
 else if($type=='coach'){
            $output .= "
            <div class='coachdisplay'>
                <h3>{$row['fname']}</h3>
                <h3>{$row['lname']}</h3>
                <h3>{$row['age']}</h3>
                <h3>{$row['gender']}</h3>
                <h3>{$row['rate']}</h3>
                <h3>{$row['salary']}</h3>
                <h3>{$row['experience']}</h3>
                <h3>{$row['phonenb']}</h3>
                <h3>{$row['locknb']}</h3>
                <h3>{$row['trainingdays']}</h3>
                 <form action='' method='post'>
                  <input type='hidden' name='currentSection' value='coaches'>
                <button type='submit' value='{$row['cid']}' name='delete' class='deletebtn'>delete</button>
                <button type='submit' value='{$row['cid']}' name='edit' class='editbtn'>Edit</button>
                </form>
            </div>";
        }
        else if($type=='product'){
            $output .= "
          <div class='product-item'>
    <img src='gymimage/{$row['product_img']}' alt='{$row['type']}'>
    <h3>{$row['type']}</h3>
<form action='' method='post'>
 <input type='hidden' name='currentSection' value='products'>
    <div>
        <label>Quantity:</label>
        <input type='number' value='{$row['quantity']}' disabled>
    </div>

    <div>
        <label>Price:</label>
        <input type='number' value='{$row['price']}' disabled>
    </div>

    
    <label for='sell'>SellQuantity</label>
    <input type='number' name='sellquantity'>
        <div class='product-actions'>
            <button type='submit' name='sell' value='{$row['product_id']}'>Sell</button>
            <button type='submit' name='edit' value='{$row['product_id']}' class='edit'>Edit</button>
            <button type='submit' name='delete' value='{$row['product_id']}' class='delete'>Delete</button>
        </div>
    </form>
</div>
";
        }
        else if($type=='section'){
            $output .= "
           <div class='section-item'>
                <h3>Section: {$row['sectype']}</h3>
                <p>Price: {$row['secprice']}</p>
                <p>Course: {$row['coursetype']}</p>
                <p>Time: {$row['sessiontime']}</p>
                <p>Date: {$row['sessiondate']}</p>
            </div>";
        }
    }

    return $output;
}
function displayall($type, $adminid){
    if($type === ''){
        return "<p style='color:red;text-align:center;'>Please Select Section</p>";
    }

    include 'connect.php';

    $query="SELECT t.*, a.username 
            FROM admin a
            JOIN $type t ON a.Admin_id = t.Admin_id
            WHERE a.Admin_id='$adminid'";

    $sql=mysqli_query($conn,$query);

    if(mysqli_num_rows($sql) == 0){
        return "<p style='color:red;text-align:center;'>No result Found</p>";
    }

    $output = "";
    
while($row = mysqli_fetch_assoc($sql)){
if($type=='member'){
    $output .= "
    <div class='memberdisplay'>
        <h3>{$row['fname']}</h3>
        <h3>{$row['lname']}</h3>
        <h3>{$row['age']}</h3>
        <h3>{$row['gender']}</h3>
        <h3>{$row['sub_date']}</h3>
        <h3>{$row['end_date']}</h3>
        <h3>{$row['weight']}</h3>
        <h3>{$row['height']}</h3>
        <h3>{$row['locknb']}</h3>
        <h3>{$row['phonenb']}</h3>
            <form action='' method='post'>
            <input type='hidden' name='currentSection' value='members'>
                <button type='submit' value='{$row['mid']}' name='delete' class='deletebtn'>delete</button>
                <button type='submit' value='{$row['mid']}' name='edit' class='editbtn'>Edit</button>
            </form>
    </div>";
}

   else if($type=='coach'){
            $output .= "
            <div class='coachdisplay'>
                <h3>{$row['fname']}</h3>
                <h3>{$row['lname']}</h3>
                <h3>{$row['age']}</h3>
                <h3>{$row['gender']}</h3>
                <h3>{$row['rate']}</h3>
                <h3>{$row['salary']}</h3>
                <h3>{$row['experience']}</h3>
                <h3>{$row['phonenb']}</h3>
                <h3>{$row['locknb']}</h3>
                <h3>{$row['trainingdays']}</h3>
                <form action='' method='post'>
                <input type='hidden' name='currentSection' value='coaches'>
                <button type='submit' value='{$row['cid']}' name='delete' class='deletebtn'>delete</button>
                <button type='submit' value='{$row['cid']}' name='edit' class='editbtn'>Edit</button>
                </form>
            </div>";
        }

       else if($type == 'product'){
            $output .= "
          <div class='product-item'>
    <img src='gymimage/{$row['product_img']}' alt='{$row['type']}'>
    <h3>{$row['type']}</h3>
<form action='' method='post'>
<input type='hidden' name='currentSection' value='products'>
    <div>
        <label>Quantity:</label>
        <input type='number' name='quantity' value='{$row['quantity']}' disabled>
    </div>

    <div>
        <label>Price:</label>
        <input type='number' name='price' value='{$row['price']}' disabled>
    </div>

    
    <label for='sell'>SellQuantity</label>
    <input type='number' name='sellquantity'>
        <div class='product-actions'>
            <button type='submit' name='sell' value='{$row['product_id']}'>Sell</button>
            <button type='submit' name='edit' value='{$row['product_id']}' class='edit'>Edit</button>
            <button type='submit' name='delete' value='{$row['product_id']}' class='delete'>Delete</button>
        </div>
    </form>
</div>
";
        }
        else if($type == 'section'){
            $output .= "
            <div class='section-item'>
                <h3>Section: {$row['sectype']}</h3>
                <p>Price: {$row['secprice']}</p>
                <p>Course: {$row['coursetype']}</p>
                <p>Time: {$row['sessiontime']}</p>
                <p>Date: {$row['sessiondate']}</p>
            </div>";
        }
    }

    return $output;
    
}

function insert($type, $condition){
    if($type === ''){
        echo "<script>alert('Table name is empty');</script>";
        return;
    }

    include 'connect.php';

    $query = "INSERT INTO $type $condition";
    $result = mysqli_query($conn, $query);

    if(!$result){
        die("<pre>INSERT ERROR:\n" . mysqli_error($conn) . "\n\n$query</pre>");
    } else {
        echo "<script>alert('Inserted successfully into $type');</script>";
    }
}
function delete($type,$condition){
    include 'connect.php';
    if($type === ''){
        echo "<script>alert('Table name is empty');</script>";
        return;
    }
    $query = "DELETE FROM $type WHERE $condition";
    mysqli_query($conn,$query);
    if(mysqli_affected_rows($conn)){
        return "The $type id deleted from the database";
    }else{
        return die("<pre>INSERT ERROR:\n" . mysqli_error($conn) . "\n\n$query</pre>");
    }

}
function sell($id){
    include 'connect.php';

    // Get the quantity user wants to sell and the price
    $sellquantity = (int)($_POST['sellquantity'] ?? 0);
    $productprice = (float)($_POST['productprice'] ?? 0);
    
    // Fetch current product quantity from database
    $query = "SELECT quantity FROM product WHERE product_id = '$id'";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        echo "<script>alert('Database error: " . mysqli_error($conn) . "');</script>";
        return false;
    }
    
    $row = mysqli_fetch_assoc($result);
    $productquantity = (int)($row['quantity'] ?? 0);
    
    // Validate sell quantity
    if ($sellquantity <= 0) {
        echo "<script>alert('Please enter a valid quantity to sell');</script>";
        return false;
    }
    
    if ($sellquantity > $productquantity) {
        echo "<script>alert('Sell quantity ($sellquantity) is more than available quantity ($productquantity)');</script>";
        return false;
    }
    
    // Update the quantity
    $updateQuery = "UPDATE product SET quantity = quantity - $sellquantity WHERE product_id = '$id'";
    mysqli_query($conn, $updateQuery);
    
    if (mysqli_affected_rows($conn) > 0) {
        $total = $sellquantity * $productprice;
        echo "<script>alert('Product sold successfully! Total price: $" . number_format($total, 2) . "');</script>";
        return true;
    } else {
        echo "<script>alert('Failed to update product quantity');</script>";
        return false;
    }
}






?>