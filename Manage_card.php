<?php
session_start();
$session_id=session_id();

 //DATABASE CONNECTION
$conn=new mysqli("localhost:3307","root","","coffee");


// INSERT QUERY
if(isset($_POST['Add_to_card'])){
    $name=$_POST['name'];
    $price=$_POST['price'];
    $img=$_POST['img'];
    $quantity=$_POST['quantity'];

   $total=$price * $quantity;

   // Purane items delete kar do is session k
  // mysqli_query($conn, "DELETE FROM card WHERE session_id = '$session_id'");
 
  $session_id = isset($_COOKIE['cart_session']) ? $_COOKIE['cart_session'] : session_id();


    $sql="INSERT INTO `card`(`name` , `price`, `img`, `quantity`, `total` ,`session_id`)VALUES('$name','$price', '$img','$quantity','$total','$session_id')";
    $result=mysqli_query($conn,$sql);




    if($result){
        header("Location:viewcard.php");
        exit();
    }else{
        echo"error".mysqli_error($conn);
    }
}
  //if item alrerdy in card
    $sql="SELECT * FROM card WHERE name='$name' AND session_id='$session_id'";
    $result=mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){
        $row=mysqli_fetch_assoc($result);
        $new_quantity=$row['quantity']+$quantity;
        $new_total=$row['price']* $new_quantity;
    }
   

?>



