<?php
function Search($type,$condition){
    include 'connect.php';
    $query="SELECT * FROM $type $condition";
    $sql=mysqli_query($conn,$query);
    if($row=mysqli_fetch_assoc($sql)){
        if($type=='member'){
        return "<tr>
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
             </tr>
             ";
        }else if($type=='coach'){
            return "<tr>
             <td>fname</td>
             <td>lname</td>
             <td>age</td>
             <td>gender</td>
             <td>rate</td>
             <td>salary</td>
             <td>experience</td>
             <td>phonenb</td>
             <td>lock nb</td>
             <td>trianing days</td> 
             </tr>
             <tr>
             <td>{$row['fname']}</td>
             <td>{$row['lname']}</td>
             <td>{$row['age']}</td>
             <td>{$row['gender']}</td>
             <td>{$row['rate']}</td>
             <td>{$row['salary']}</td>
             <td>{$row['experience']}</td>
             <td>{$row['phone nb']}</td>
             <td>{$row['lock nb']}</td>
             <td>{$row['training days']}</td>
             </tr>
             ";
        }else if($type=='product'){
            return "<tr>
             <td>type</td>
             <td>price</td>
             <td>quantity</td> 
             </tr>
             <tr>
             <td>{$row['type']}</td>
             <td>{$row['price']}</td>
             <td>{$row['quantity']}</td>
             </tr>
             ";
        }else if($type=='section'){
             return "<tr>
             <td>section type</td>
             <td>section price</td>
             <td>course type</td>
             <td>session time</td>
             <td>session date</td> 
             </tr>
             <tr>
             <td>{$row['sec type']}</td>
             <td>{$row['sec price']}</td>
             <td>{$row['course type']}</td>
             <td>{$row['session time']}</td>
             <td>{$row['session date']}</td>
             </tr>
             ";
        } 
        else{
            return "<tr style='color:red;'>No result Founded</tr>";
        }
    }
}




?>