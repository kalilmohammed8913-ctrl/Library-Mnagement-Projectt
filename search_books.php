<?php

session_start();

include "db.php";


if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


$search="";


if(isset($_GET['search']))
{

$search=$_GET['search'];

}



$sql="

SELECT * FROM books

WHERE book_name LIKE '%$search%'

";



$result=mysqli_query($conn,$sql);


?>


<!DOCTYPE html>

<html>

<head>


<title>Search Books</title>


<style>


body{

font-family:Arial;

background:#f4f6f9;

}



.container{

width:90%;

margin:30px auto;

}



.search-box{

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



table{

width:100%;

background:white;

margin-top:30px;

border-collapse:collapse;

}



th{

background:#007bff;

color:white;

padding:12px;

}



td{

padding:12px;

text-align:center;

border-bottom:1px solid #ddd;

}



.btn{

background:#007bff;

color:white;

padding:10px 20px;

text-decoration:none;

border-radius:5px;

}



</style>


</head>


<body>



<div class="container">



<a href="dashboard.php" class="btn">

← Dashboard

</a>



<h2>

🔍 Search Books

</h2>



<div class="search-box">


<form method="GET">


<input type="text"

name="search"

placeholder="Enter Book Name"

value="<?php echo $search; ?>">



<button>

Search

</button>



</form>


</div>





<table>


<tr>

<th>Book Name</th>

<th>Available</th>

<th>Status</th>

</tr>



<?php


while($row=mysqli_fetch_assoc($result))

{


?>

<tr>


<td>

<?php echo $row['book_name']; ?>

</td>


<td>

<?php echo $row['available']; ?>

</td>


<td>


<?php


if($row['available']>0)

{

echo "Available";

}

else

{

echo "Not Available";

}


?>


</td>


</tr>


<?php

}

?>


</table>



</div>



</body>


</html>