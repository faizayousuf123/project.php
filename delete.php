
<?php
  session_start();
  $session_id=session_id();

$conn=new mysqli("localhost:3307","root","","coffee");

 if(isset($_POST['id'])){
  $id=($_POST['id']);
 }
 $sql = "DELETE FROM card WHERE id = $id";
   if($conn->query($sql)===TRUE){
    echo "DELETED ";
   }else{
    echo"ERROR",$conn->error;
   }


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  

</body>
</html>