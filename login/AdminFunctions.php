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
            <tr>
                <td>fname</td>
                <td>lname</td>
                <td>age</td>
                <td>gender</td>
                <td>weight</td>
                <td>height</td>
                <td>locknb</td>
                <td>phonenb</td>
            </tr>  
            <tr>
                <td>{$row['fname']}</td>
                <td>{$row['lname']}</td>
                <td>{$row['age']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['weight']}</td>
                <td>{$row['height']}</td>
                <td>{$row['locknb']}</td>
                <td>{$row['phonenb']}</td>
            </tr>";
        }
        else if($type=='coach'){
            $output .= "
            <tr>
                <td>fname</td>
                <td>lname</td>
                <td>age</td>
                <td>gender</td>
                <td>rate</td>
                <td>salary</td>
                <td>experience</td>
                <td>phonenb</td>
                <td>locknb</td>
                <td>trainingdays</td>
            </tr>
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
            </tr>";
        }
        else if($type=='product'){
            $output .= "
            <tr>
                <td>type</td>
                <td>price</td>
                <td>quantity</td>
            </tr>
            <tr>
                <td>{$row['type']}</td>
                <td>{$row['price']}</td>
                <td>{$row['quantity']}</td>
            </tr>";
        }
        else if($type=='section'){
            $output .= "
            <tr>
                <td>sectype</td>
                <td>secprice</td>
                <td>coursetype</td>
                <td>sessiontime</td>
                <td>sessiondate</td>
            </tr>
            <tr>
                <td>{$row['sectype']}</td>
                <td>{$row['secprice']}</td>
                <td>{$row['coursetype']}</td>
                <td>{$row['sessiontime']}</td>
                <td>{$row['sessiondate']}</td>
            </tr>";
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






?>