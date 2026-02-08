<?php
  session_start();
  $session_id=session_id();
$conn = new mysqli("localhost", "root", "", "coffee");

 /*if(isset($_POST['id']) && isset ($_POST['action'])){
    $id = intval($_POST['id']);
    $action = $_POST['action'];



$result= $conn->query("SELECT quantity FROM card WHERE id= $id");
if($result && $result-> num_rows > 0) {
    $row= $result->fetch_assoc();
    $quantity= $row['quantity'];
}


if($action =='increase'){
    $quantity++;

} elseif ($action=="decrease"&& $quantity>1){
    $quantity--;
}


$conn->query("UPDATE card SET quantity=$quantity where id=$id");
echo $quantity;
} else{
    echo"0";
}*/
 $sql="UPDATE card SET quantity='$new_quantity',total='$new_total',WHERE id=" .$row['id'];
   $conn->query($update);  

    



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quantity update</title>
</head>
<body>




</body>
</html>