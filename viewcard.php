<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
</head>
<body>


<?php 
  session_start();
  $session_id=session_id();



$conn=new mysqli("localhost:3307","root","","coffee");
 
 //FETCH QUERY
$sql="select * FROM `card` where session_id ='$session_id'";
 $result=mysqli_query($conn,$sql);
?>
 <div class="container mt-5">
 
    <div class="card-body">
<h2>Your Card</h2>
<table class="table table-bordered">
   <thead>
 <tr>
    <th>id</th>
    <th>Name</th>
    <th>Image</th> 
   <th> price</th>
   <th>Quantity</th>
   <th>Total</th>
   <th>Action</th>
   
 </tr>
 </thead>


<tbody>

<?php 
$grand_total = 0;

while($row=mysqli_fetch_assoc($result)){
   $total = $row['price'] * $row['quantity']; // ✅ calculate here
   $grand_total += $total;
  ?>
<tr id="row_<?= $row['id'] ?>">
<td><?= $row['id']?> </td>
<td><?= $row['name']?> </td>
<td><img src="<?= $row['img'] ?>" width="80" height="80"> </td>
<td><?= $row['price']?> </td>
 <!-- Quantity with + / - buttons inside form -->
 
 <td>
   <input type="number" name="quantity" 
          value="<?= $row['quantity'] ?>" 
          min="1" max="10" 
          class="form-control" style="width:80px;">
</td>
<td><?= $row['total']?></td>

 <td>
  <button onclick="deleteitem(<?= $row['id']?>)" class="btn btn-danger btn-sm">Delete</button>
 </td>
 </tr>



<?php } ?>
</tbody>

</table>
 <!-- Buttons row -->
 <div class="d-flex justify-content-between">
<a href="checkout.php" class="btn btn-primary">checkout</a>
<a href="index.php" class="btn btn-primary">Continue Shopping</a>
</div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function deleteitem(id){
   console.log("Delete button clicked with id: " + id);
   if(confirm("Are you sure you want to delete this item?")){
      $.ajax({
         url: "delete.php",
         type: "POST",
         data: { id: id },
         success: function(response){
            alert("Server says: " + response);
            if(response.includes("DELETED")){
               $("#row_"+id).remove();
            }
         },
         error: function(xhr, status, error){
            alert("AJAX Error: " + error);
         }
      });
   }
}
</script>



  
</body>
</html>