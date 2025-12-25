<?php
function Search($type, $condition){
    if(empty($type)){
        return "<p style='color:red;text-align:center;'>Please Select Section</p>";
    }

    include '../connect.php';

    // Build query based on type
    switch($type){
        case 'member':
            $query = "
                SELECT t.*, a.username AS admin_name, c.fname AS coach_name
                FROM member t
                JOIN users a ON a.Admin_id = t.Admin_id
                LEFT JOIN coach c ON t.cid = c.cid
                $condition
            ";
            break;

        case 'coach':
            $query = "
                SELECT t.*, a.username AS admin_name
                FROM coach t
                JOIN users a ON t.Admin_id = a.Admin_id
                $condition
            ";
            break;

        case 'product':
            $query = "
                SELECT t.*, a.username AS admin_name
                FROM product t
                JOIN users a ON t.Admin_id = a.Admin_id
                $condition
            ";
            break;

        case 'section':
            $query = "
                SELECT t.*, a.username AS admin_name
                FROM section t
                JOIN users a ON t.Admin_id = a.Admin_id
                $condition
            ";
            break;

        default:
            return "<p style='color:red;text-align:center;'>Invalid Type</p>";
    }

    $sql = mysqli_query($conn, $query);

    if(mysqli_num_rows($sql) == 0){
        return "<p style='color:red;text-align:center;'>No result Found</p>";
    }

    $output = "";

    while($row = mysqli_fetch_assoc($sql)){
        switch($type){
            case 'member':
                $output .= "
                <tr>
                    <td>{$row['fname']}</td>
                    <td>{$row['lname']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['sub_date']}</td>
                    <td>{$row['end_date']}</td>
                    <td>{$row['weight']}</td>
                    <td>{$row['height']}</td>
                    <td>{$row['locknb']}</td>
                    <td>{$row['phonenb']}</td>
                    <td>".($row['coach_name'] ?? 'No Coach')."</td>
                    <td><form action='' method='post'>
                        <input type='hidden' name='currentSection' value='members'>
                        <button type='submit' value='{$row['mid']}' name='delete' class='delete'>Delete</button>
                        </form>
                    </td>
                    <td>
                    <form action='updatemember.php' method='post'>
                        <button type='submit' value='{$row['mid']}' name='edit' class='edit'>Edit</button>
                    </form>
                    </td>
                </tr>
                ";
                break;

            case 'coach':
                $output .= "
                <tr>
                    <td>{$row['fname']}</td>
                    <td>{$row['lname']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['rate']}</td>
                    <td>{$row['salary']}</td>
                    <td>{$row['experience']}</td>
                    <td>{$row['phonenb']}</td>
                    <td>{$row['locknb']}</td>
                    <td>{$row['trainingdays']}</td>
                    <td><form action='' method='post'>
                        <input type='hidden' name='currentSection' value='coaches'>
                        <button type='submit' value='{$row['cid']}' name='delete' class='delete'>Delete</button>
                    </form>
                    </td>
                    <td>
                    <form action='updatecoach.php' method='post'>
                        <input type='hidden' name='currentSection' value='coaches'>
                        <button type='submit' value='{$row['cid']}' name='edit' class='edit'>Edit</button>
                    </form>
                    </td>
                    </tr>
                ";
                break;

case 'product':
                $output .= "
                <div class='product-item'>
                    <img src='../gymimage/{$row['product_img']}' alt='{$row['type']}'>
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
                        <label for='sell'>Sell Quantity</label>
                        <input type='number' name='sellquantity' min='0'>
                        <div class='product-actions'>
                            <button type='submit' name='sell' value='{$row['product_id']}'>Sell</button>
                            <button type='submit' name='delete' value='{$row['product_id']}' class='delete'>Delete</button> 
                    </form>
                    <form action='updateproducts.php' method='post'>
                        <button type='submit' name='edit' value='{$row['product_id']}' class='edit'>Edit</button>
                    </form>
                    </div>
                </div>";
                break;


             case 'section':
                $output .= "
                <div class='section-item'>
    <h3>Section: {$row['sectype']}</h3>
    <p>Price: {$row['secprice']}</p>
    <p>Course: {$row['coursetype']}</p>
    <p>Time: {$row['sessiontime']}</p>
    <p>Date: {$row['sessiondate']}</p>

    <div style='display:flex; gap:10px;'>
        <form action='' method='post' style='flex:1; margin:0;'>
            <input type='hidden' name='currentSection' value='section'>
            <button type='submit' name='delete' value='{$row['section_id']}' class='delete'>Delete</button>
        </form>
        <form action='updatesection.php' method='post' style='flex:1; margin:0;'>
            <button type='submit' name='edit' value='{$row['section_id']}' class='edit'>Edit</button>
        </form>
    </div>
</div>
";
        }
    }

    return $output;
}


function displayall($type, $adminid){
    if(empty($type)){
        return "<p style='color:red;text-align:center;'>Please Select Section</p>";
    }

    include '../connect.php';

    $query = "SELECT t.*, a.username 
              FROM users a
              JOIN $type t ON a.Admin_id = t.Admin_id
              WHERE a.Admin_id = '$adminid'";

    $sql = mysqli_query($conn, $query);

    if(mysqli_num_rows($sql) == 0){
        return "<p style='color:red;text-align:center;'>No result Found</p>";
    }

    $output = "";
    while($row = mysqli_fetch_assoc($sql)){
        $output .= Search($type, "WHERE t.".($type=='member'?'mid':($type=='coach'?'cid':($type=='product'?'product_id':'section_id')))."='{$row[($type=='member'?'mid':($type=='coach'?'cid':($type=='product'?'product_id':'section_id')))]}'");
    }

    return $output;
}

function insert($type, $condition){
    if($type === ''){
        echo "<script>alert('Table name is empty');</script>";
        return;
    }

    include '../connect.php';

    $query = "INSERT INTO $type $condition";
    $result = mysqli_query($conn, $query);

    if(!$result){
        die("<pre>INSERT ERROR:\n" . mysqli_error($conn) . "\n\n$query</pre>");
    } else {
        echo "<script>alert('Inserted successfully into $type');</script>";
    }
}
function delete($type,$condition){
    include '../connect.php';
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
function deletesales($condition){
    include '../connect.php';
    if($type === ''){
        echo "<script>alert('Table name is empty');</script>";
        return;
    }
    $query = "UPDATE sales SET is_deleted=1 WHERE $condition";
    mysqli_query($conn,$query);
    if(mysqli_affected_rows($conn)){
        return "The $type id deleted from the database";
    }else{
        return die("<pre>INSERT ERROR:\n" . mysqli_error($conn) . "\n\n$query</pre>");
    }

}
function sell($id,$adminid){
    include '../connect.php';
    $currentDate = date("Y-m-d"); 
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
    $insertsales = "INSERT INTO sales(product_id,Admin_id,quantity,sale_date) VALUES($id,$adminid,$sellquantity,'$currentDate')";
    mysqli_query($conn, $updateQuery);
    mysqli_query($conn, $insertsales);
    if (mysqli_affected_rows($conn) > 0) {
        $total = $sellquantity * $productprice;
        echo "<script>alert('Product sold successfully! Total price: $" . number_format($total, 2) . "');</script>";
        return true;
    } else {
        echo "<script>alert('Failed to update product quantity');</script>";
        return false;
    }
}
function displaysales($admin_id){
    include '../connect.php';
    $query = "SELECT s.product_id, p.type, s.quantity, s.sale_date, s.sale_time,s.sale_id
              FROM sales s
              JOIN product p ON p.product_id = s.product_id
              WHERE s.Admin_id = '$admin_id'
              AND s.is_deleted=0";
              
    $sql = mysqli_query($conn, $query);

    // Table header
    $output = "
        <tr>
            <td>Product ID</td>
            <td>Product Type</td>
            <td>Quantity Sold</td>
            <td>Sale Date</td>
            <td>Sale Time</td>
            <td>Delete</td>
        </tr>
    ";

    // Table rows
    while($row = mysqli_fetch_assoc($sql)){
        $output .= "
            <tr>
                <td>{$row['product_id']}</td>
                <td>{$row['type']}</td>
                <td>{$row['quantity']}</td>
                <td>{$row['sale_date']}</td>
                <td>{$row['sale_time']}</td>
                <td>
                <form action='' method='post'>
                 <button type='submit' name='delete' class='delete' value='{$row['sale_id']}'>Delete</button>
                </form>
                </td>
            </tr>
        ";
    }

    return $output;
}
function getMonthlyGain($admin_id){
    include '../connect.php';

    $query = "SELECT DATE_FORMAT(s.sale_date, '%Y-%m') AS month,
                     SUM(s.quantity * p.price) AS monthly_gain
              FROM sales s
              JOIN product p ON p.product_id = s.product_id
              WHERE s.Admin_id = '$admin_id'
              GROUP BY month
              ORDER BY month ASC";

    $result = mysqli_query($conn, $query);

    $output = [];
    while($row = mysqli_fetch_assoc($result)){
        $output[$row['month']] = $row['monthly_gain'];
    }

    return $output; // returns an associative array: ['2025-12' => 1500, ...]
}
function update($type,$condition){
        if($type === ''){
        echo "<script>alert('Table name is empty');</script>";
        return;
    }

    include '../connect.php';

    $query = "UPDATE $type SET $condition";
    $result = mysqli_query($conn, $query);

    if(!$result){
        die("<pre>INSERT ERROR:\n" . mysqli_error($conn) . "\n\n$query</pre>");
    } else {
        echo "<script>alert('Inserted successfully into $type');</script>";
    }
}
function validateInput($type, $value) {
    $value = trim($value); // Remove extra spaces
    switch($type) {
        case 'name':
            // Letters only (allow space and hyphen)
            return preg_match("/^[a-zA-Z\s-]{2,50}$/", $value);

        case 'age':
            // 1-120
            return preg_match("/^(?:1[01][0-9]|120|[1-9][0-9]?)$/", $value);


        case 'phone':
            // 8-15 digits, can start with + for country code
            return preg_match("/^\+?\d{8,15}$/", $value);

        case 'username':
            // Letters, numbers, underscore, 3-20 chars
            return preg_match("/^[a-zA-Z0-9_]{3,20}$/", $value);

        case 'password':
            // Minimum 6 chars, at least 1 number and 1 letter
            return preg_match("/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/", $value);


        default:
            return false;
    }
}
?>