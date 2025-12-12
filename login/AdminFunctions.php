<?php
function Search($type,$searchquery){
    include 'connect.php';
    $sql=mysqli_query($conn,$searchquery);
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
        }else{
            return "<tr style='color:red;'>No result Founded</tr>";
        }
    }
}




?>