<?php
session_start();
$session_id=session_id();
$conn=new mysqli("localhost:3307","root","","coffee");


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
   </head>
  
     
   
 <div id="carouselExample" class="carousel slide">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://media.istockphoto.com/id/1400194993/photo/cappuccino-art.webp?a=1&b=1&s=612x612&w=0&k=20&c=CN_BYkO9GKOH4JgMebiKOlqtMwgE_yGoX0_vOVHvEJs="class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1564327367919-cb377ea6a88f?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NjJ8fGNhZmV8ZW58MHx8MHx8fDA%3D"class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1497636577773-f1231844b336?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8ODZ8fGNvZmZlZXxlbnwwfHwwfHx8MA%3D%3D" class="d-block w-100" alt="...">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
 
     <header><ul class="nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#Ice-Coffee">Ice Coffee</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#Hot Coffee ">Hot Coffee</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#Frapped Coffee">Frapped</a>
          
          
          <li class="nav-item">
            <a class="nav-link" href="#Matcha">Matcha</a>
          </li>
           
          <li class="nav-item">
            <a class="nav-link" href="#Frapped Coffee">Frapped Coffee     `</a>
          </li>
          
          
        </ul>
        </header>
       
 <h1 id="Ice-Coffee">Ice coffee</h1>

        <div class="container mt-4">
          <div class="row">

           <div class="col-md-4">
            <form action="Manage_card.php" method="POST">
        <div class="card" style="width: 18rem;">
          <img src="https://media.istockphoto.com/id/1977903702/photo/dalgona-coffee-whipped-instant-coffee-in-a-glass-with-beans-and-shadow-on-a-light-background.webp?a=1&b=1&s=612x612&w=0&k=20&c=RWxqm1iST81bhBZRiYyp2YZ6E81pf0TzcOIayLd21Zg=" class="card-img-top" alt="">
          <div class="card-body text-center" >
            <h5 class="card-title"> Bueno (Ice coffee)</h5>
            <p class="card-text">Price:Rs 750</p>
           <button type="submit" class="btn btn-info"name="Add_to_card">Add to card</button>
           <input type="hidden" name="name" Value="Bueno (Ice coffee)">
           <input type="hidden" name="price" value="600">
           <input type="number" name="quantity" value="1" min="1">
    <input type="hidden" name="img" value="https://media.istockphoto.com/id/1977903702/photo/dalgona-coffee-whipped-instant-coffee-in-a-glass-with-beans-and-shadow-on-a-light-background.webp?a=1&b=1&s=612x612&w=0&k=20&c=RWxqm1iST81bhBZRiYyp2YZ6E81pf0TzcOIayLd21Zg=">
        
          </div>
        </div>
 </form>
 </div>
        

        <div class="col-md-4">
        <form action="Manage_card.php" method="POST">
        <div class="card" style="width: 18rem;">
          <img src="https://media.istockphoto.com/id/2162187629/photo/pictures-of-menu-coffee-with-latte-ice-coffee-serving-on-white-background-coffee-beans-spread.webp?a=1&b=1&s=612x612&w=0&k=20&c=YPjIj15DXNrlR-bCHar-m92Wq5RwTeDqVEpDq1fUFWc=" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">Milano Trimusu</h5>
            <p class="card-text">Price:Rs 750</p>
            <button type="submit"class="btn btn-info"name="Add_to_card">Add to card</button>
            <input type="hidden"name="name"value="Milano Trimusu">
            <input type="hidden"name="price"value="750">
            <input type="number" name="quantity" value="1" min="1">
            <input type="hidden"name="img"value="https://media.istockphoto.com/id/2162187629/photo/pictures-of-menu-coffee-with-latte-ice-coffee-serving-on-white-background-coffee-beans-spread.webp?a=1&b=1&s=612x612&w=0&k=20&c=YPjIj15DXNrlR-bCHar-m92Wq5RwTeDqVEpDq1fUFWc=">
  
          </div>
        </div>
            
       </form>
        </div>
      
        <div class="col-md-4">
          <form action="Manage_card.php" method="POST">    
            <div class="card" style="width: 18rem;">
          <img src="https://media.istockphoto.com/id/1353598939/photo/fresh-coffee.webp?a=1&b=1&s=612x612&w=0&k=20&c=sCmLqkYjO7O4ri3scyJaRCDit0ffYVMDT7gxIL-e32E=" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">Signature Coffee</h5>
            <p class="card-text">Price:Rs 750</p>
            <button type="submit" class="btn btn-info"name="Add_to_card">Add to card</button>
            <input type="hidden"name="name"value="Signature Coffee">
            <input type="hidden"name="price" value="750">
            <input type="number" name="quantity" value="1" min="1">
            <input type="hidden"name="img" value="https://media.istockphoto.com/id/1353598939/photo/fresh-coffee.webp?a=1&b=1&s=612x612&w=0&k=20&c=sCmLqkYjO7O4ri3scyJaRCDit0ffYVMDT7gxIL-e32E=">
          

            
     </div>
     </div>
        
     </form>
     </div></div>

       
      
  

    
      <h1 id="Hot Coffee"> Hot Coffee</h1>
      
       <div class="container mt-4">
       
        <div class="row">

           <div class="col-md-4">
           
        <div class="card" style="width: 18rem;">
        <form action="Manage_card.php" method="POST">
          <img src="https://plus.unsplash.com/premium_photo-1674407009848-4da7a12b6b25?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8aG90JTIwY29mZmVlfGVufDB8fDB8fHww" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">Expresso</h5>
            <p class="card-text">Price:Rs 600</p>
            <button type="submit"class="btn btn-info" name="Add_to_card">add to card</button>
            <input type="hidden"name="name"value="Expresso">
            <input type="hidden" name="price"value="650">
            <input type="number" name="quantity" value="1" min="1">
            <input type="hidden"name="img"value="https://plus.unsplash.com/premium_photo-1674407009848-4da7a12b6b25?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8aG90JTIwY29mZmVlfGVufDB8fDB8fHww">
          </div>
          </form>
          </div>
        </div>
     

      

     <div class="col-md-4">
     <div class="card" style="width: 18rem;">
     <form action="Manage_card.php" method="POST">
 <img src="https://media.istockphoto.com/id/2150137079/photo/a-woman-and-a-man-enjoying-coffee-together-in-a-cafe.jpg?s=612x612&w=0&k=20&c=UExzLMc49nFpGr0u5PQ6T3FcLuRis1po7j7YYwvJkP0=" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">Hazelnut</h5>
            <p class="card-text">Price:Rs 650</p>
         <button type="submit" class="btn btn-info" name="Add_to_card">Add to card</button>
            <input type="hidden" name="name"value="Hazelnut">
            <input type="hidden"name="price"value="650">
            <input type="number" name="quantity" value="1" min="1">
            <input type="hidden"name="img" value="https://media.istockphoto.com/id/2150137079/photo/a-woman-and-a-man-enjoying-coffee-together-in-a-cafe.jpg?s=612x612&w=0&k=20&c=UExzLMc49nFpGr0u5PQ6T3FcLuRis1po7j7YYwvJkP0=">

          </div>
        
         </form>
       
          </div></div>
    
          <div class="col-md-4">
     <div class="card" style="width: 18rem;">
     <form action="Manage_card.php" method="POST">
 <img src="https://media.istockphoto.com/id/2150137079/photo/a-woman-and-a-man-enjoying-coffee-together-in-a-cafe.jpg?s=612x612&w=0&k=20&c=UExzLMc49nFpGr0u5PQ6T3FcLuRis1po7j7YYwvJkP0=" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">Hazelnut</h5>
            <p class="card-text">Price:Rs50</p>
         <button type="submit" class="btn btn-info" name="Add_to_card">Add to card</button>
            <input type="hidden" name="name"value="Hazelnut">
            <input type="hidden"name="price"value="800">
            <input type="number" name="quantity" value="1" min="1">
            <input type="hidden"name="img" value="https://media.istockphoto.com/id/2150137079/photo/a-woman-and-a-man-enjoying-coffee-together-in-a-cafe.jpg?s=612x612&w=0&k=20&c=UExzLMc49nFpGr0u5PQ6T3FcLuRis1po7j7YYwvJkP0=">

          </div>
        
         </form>
       
          </div></div>

                       
        <h1 id="Matcha">Matcha</h1>
        <div class="container mt-4">
          <div class="row">

           <div class="col-md-4">
        <div class="card" style="width: 18rem;">
        <form action="Manage_card.php" method="POST">
          <img src="https://media.istockphoto.com/id/1862460349/photo/a-cup-of-latte-and-matcha-latte-on-white-table.webp?a=1&b=1&s=612x612&w=0&k=20&c=g61KOVLs0bfpd-bEvmhAEEyxsxjUZpUe5woocOu39lE=" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">Frapped blended</h5>
            <p class="card-text">price:Rs800.</p>
            <button type="submit" class="btn btn-info" name="Add_to_card">Add to card</button>
            <input type="hidden"name="name"value=" Frapped blended">
            <input type="hidden"name="price"value="800">
            <input type="number" name="quantity" value="1" min="1">
            <input type="hidden"name="img"value="https://media.istockphoto.com/id/1862460349/photo/a-cup-of-latte-and-matcha-latte-on-white-table.webp?a=1&b=1&s=612x612&w=0&k=20&c=g61KOVLs0bfpd-bEvmhAEEyxsxjUZpUe5woocOu39lE=">
          </div>
          </form>
        </div>
        </div>

        <div class="col-md-4">
        <div class="card" style="width: 18rem;">
        <form action="Manage_card.php" method="POST">
          <img src="https://media.istockphoto.com/id/1337307134/photo/close-up-of-a-female-hand-placing-dalgona-matcha-latte-glasses.webp?a=1&b=1&s=612x612&w=0&k=20&c=fdxl7RQ7Yq8zhh_StRyWnwTLuCYXKA_gClTCkXIFGQU=" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">Frapped ice </h5>
            <p class="card-text">price:RS:700</p>
            <button type="submit" class="btn btn-info" name="Add_to_card">Add to card</button>
         <input type="hidden" name="name"value=" Frapped ice">
         <input type="hidden" name="name" value="price">
         <input type="number" name="quantity" value="1" min="1">
         <input type="hidden" name="img"value="https://media.istockphoto.com/id/1337307134/photo/close-up-of-a-female-hand-placing-dalgona-matcha-latte-glasses.webp?a=1&b=1&s=612x612&w=0&k=20&c=fdxl7RQ7Yq8zhh_StRyWnwTLuCYXKA_gClTCkXIFGQU="class="card-img-top"alt="">
         
          </div>
          </form>
        </div>
        </div>
  

       <div class="col-md-4">
        <div class="card" style="width: 18rem;">
        <form action="Manage_card.php" method="POST">
          <img src="https://media.istockphoto.com/id/958377604/photo/coffee.webp?a=1&b=1&s=612x612&w=0&k=20&c=ipWMBZky-ojWnPllNIiOyl7ttA6axrmSXlkZKiZxr6U=" class="card-img-top"alt="">

      <div class="card-body text-center">
            <h5 class="card-title">Cold Frapped</h5>
 <p class="card-text">price:RS:700</p>
            <button type="submit" class="btn btn-info" name="Add_to_card">Add to card</button>
         <input type="hidden" name="name"value=" Frapped ice">
         <input type="hidden" name="name" value="price">
         <input type="number" name="quantity" value="1" min="1">
            <input type="hidden" name="img"value="https://media.istockphoto.com/id/958377604/photo/coffee.webp?a=1&b=1&s=612x612&w=0&k=20&c=ipWMBZky-ojWnPllNIiOyl7ttA6axrmSXlkZKiZxr6U=">
            </div>
          </form>
    
        </div></div>
  
       <h1 id="Frapped Coffee">Frapped Coffee</h1>
        
      <div class="container mt-4">
          <div class="row">

           <div class="col-md-4">
        <div class="card" style="width: 18rem;">
        <form action="Manage_card.php" method="POST">
          <img src="https://media.istockphoto.com/id/1935765864/photo/anonymous-young-woman-enjoys-drinking-delicious-matcha-tea-with-green-foam.webp?a=1&b=1&s=612x612&w=0&k=20&c=M7tVZ0BShf8dCZIAdZfE_HoV4g3N2KuZjiKz7lOTbUM=" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">Mocha Frappe</h5>
            <p class="card-text">price:RS900</p>
          <button type="submit"class="btn btn-info"name="Add_to_card">Add to card</button>
          <input type="hidden" name="name"value="Mocha Frappe">
             <input type="hidden" name="name" value="price">
             <input type="number" name="quantity" value="1" min="1">
             <input type="hidden" name="img"value="https://media.istockphoto.com/id/1935765864/photo/anonymous-young-woman-enjoys-drinking-delicious-matcha-tea-with-green-foam.webp?a=1&b=1&s=612x612&w=0&k=20&c=M7tVZ0BShf8dCZIAdZfE_HoV4g3N2KuZjiKz7lOTbUM=" class="card-img-top" alt="">
         

          </div>
          </form>
        </div>
        </div>

        <div class="col-md-4">
        <div class="card" style="width: 18rem;">
        <form action="Manage_card.php" method="POST">
          <img src="https://images.unsplash.com/photo-1680593180854-29eb761f76cf?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8bWF0Y2hhJTIwY29mZmVlfGVufDB8fDB8fHww" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">vanilla Frappe</h5>
            <p class="card-text">Price:Rs800</p>
            <button type="submit"class="btn btn-info"name="Add_to_card">Add to card</button>
          <input type="hidden" name="name"value="vanilla">
             <input type="hidden" name="name" value="price">
             <input type="number" name="quantity" value="1" min="1">
               <input type="hidden" name="img" value="https://images.unsplash.com/photo-1680593180854-29eb761f76cf?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8bWF0Y2hhJTIwY29mZmVlfGVufDB8fDB8fHww" class="card-img-top" alt="">
             
          </div> 
          </form>
        </div>
        </div>
        <div class="col-md-4">
        <div class="card" style="width: 18rem;">
        <form action="Manage_card.php" method="POST">
          <img src="https://images.unsplash.com/photo-1615392007796-540c8013cce7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fG1hdGNoYSUyMGNvZmZlZXxlbnwwfHwwfHx8MA%3D%3D" class="card-img-top" alt="">
          <div class="card-body text-center">
            <h5 class="card-title">cookie frappe</h5>
            <p class="card-text">Price:Rs800.</p>
            <button type="submit"class="btn btn-info"name="Add_to_card">Add to card</button>
          <input type="hidden" name="name"value="cookie frappe">
             <input type="hidden" name="name" value="price">
             <input type="number" name="quantity" value="1" min="1">
             <input type="hidden" name="img" value="https://images.unsplash.com/photo-1615392007796-540c8013cce7?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fG1hdGNoYSUyMGNvZmZlZXxlbnwwfHwwfHx8MA%3D%3D" class="card-img-top" alt="">
             </div>
          </form>
     </div>
        </div>
  
    
         

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>