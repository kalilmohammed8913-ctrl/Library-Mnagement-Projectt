<?php

session_start();

include "db.php";


if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}


$search = "";


if(isset($_GET['search']))
{
    $search = $_GET['search'];
}



$query = "

SELECT * FROM books

WHERE book_name LIKE '%$search%'

";



$result = mysqli_query($conn,$query);



?>


<!DOCTYPE html>

<html>

<head>

<title>Available Books</title>


<style>


body{

font-family:Arial;
background:#f4f6f9;

}


.container{

width:90%;
margin:30px auto;

}


.search{

background:white;
padding:20px;
border-radius:10px;

}


input{

width:80%;
padding:12px;

}


button{

padding:12px 20px;
background:#007bff;
color:white;
border:none;

}



.books{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(220px,1fr));

gap:20px;

margin-top:30px;

}



.card{

background:white;
padding:20px;
border-radius:10px;

box-shadow:0 0 10px #ccc;

text-align:center;

}



.card img{

width:150px;
height:200px;
object-fit:cover;

border-radius:8px;

}



.card h3{

color:#007bff;

}



.available{

color:green;
font-weight:bold;

}



.btn{

display:inline-block;

background:#007bff;

color:white;

padding:10px 20px;

text-decoration:none;

border-radius:5px;

margin-bottom:20px;

}


</style>


</head>


<body>


<div class="container">


<a href="student_dashboard.php" class="btn">
← Dashboard
</a>


<h2>
📚 Available Books
</h2>



<div class="search">


<form method="GET">


<input type="text"
name="search"
placeholder="Search Book"
value="<?php echo $search; ?>">



<button>
Search
</button>


</form>


</div>




<div class="books">


<?php


while($row=mysqli_fetch_assoc($result))

{


?>


<div class="card">



<?php

if(!empty($row['book_image']))

{

?>

<img src="uploads/<?php echo $row['book_image']; ?>">

<?php

}

else

{

?>

<img src="https://via.placeholder.com/150x200">

<?php

}

?>



<h3>

<?php echo $row['book_name']; ?>

</h3>



<p>

Available:

</p>


<p class="available">

<?php echo $row['available']; ?>

</p>



</div>



<?php

}

?>



</div>


</div>


</body>

</html>