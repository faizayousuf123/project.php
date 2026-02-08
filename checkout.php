<?php
session_start();
$conn=new mysqli("localhost:3307","root","","coffee");
$session_id=session_id();



if(isset($_POST['proceed'])){
    $name=$conn->real_escape_string ($_POST['name']);
    $phone=$conn->real_escape_string ($_POST['phone']);
    $email=$conn->real_escape_string ($_POST['email']);
   $address=$conn->real_escape_string ($_POST['address']);
 

    $sql="INSERT INTO `checkout`(name,phone,email,address,session_id)VALUES('$name','$phone','$email','$address','$session_id')";
    $result=mysqli_query($conn,$sql);
    if($conn->query($sql)){
      echo "<div class='alert alert-success text-center'>Order placed successfully!</div>";
  } else {
      echo "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
  }
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container my-5">
<h1 class="text-center mb-4">Checkout Page</h1>
<div class="row">
    <!-- Checkout Form -->
    <div class="col-md-6">
      <div class="card shadow p-4">
        <h3 class="mb-3">Checkout Details</h3>

      <form action="checkout.php"method="POST" style="max-width:400px; margin:auto;">
 
   <div class="row mb-3">
      <label for="name" class="form-label">Name</label>
      <input type="text" class="form-control" name="name" id="name" placeholder="Name" required>
    </div>

    <div class="row mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" name="email" id="email" placeholder="Enter your Email" required>
    </div>

    <div class="row mb-3">
      <label for="phone" class="form-label">Phone</label>
      <input type="tel" class="form-control" name="phone" id="phone" placeholder="Enter your phone" required>
    </div>

    <div class="row mb-3">
      <label for="address" class="form-label">Address</label>
      <textarea class="form-control" name="address" id="address" rows="3" placeholder="Enter your Address" required></textarea>
    </div>

    <button type="submit" name="proceed" class="btn btn-primary w-100">Place Order</button>
  

</form>



</div>
</div>

  
    

 



</body>
</html>