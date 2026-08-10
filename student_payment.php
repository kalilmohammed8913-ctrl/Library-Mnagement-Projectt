<?php

session_start();

include "db.php";


if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}


$student_id=$_SESSION['student_id'];



$result=mysqli_query(

$conn,

"SELECT

issue_books.id,

books.book_name,

issue_books.fine,

issue_books.payment_status


FROM issue_books


JOIN books

ON issue_books.book_id=books.id


WHERE issue_books.student_id='$student_id'

AND issue_books.fine>0"

);



?>



<!DOCTYPE html>

<html>

<head>

<title>Fine Payment</title>


<style>


body{

font-family:Arial;
background:#f4f6f9;

}


.container{

width:90%;
margin:30px auto;

background:white;

padding:25px;

border-radius:10px;

}



.qr{

width:200px;

}



table{

width:100%;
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

}



.btn{

background:green;
color:white;
padding:10px 15px;
text-decoration:none;
border-radius:5px;

}



</style>

</head>


<body>


<div class="container">


<a href="student_dashboard.php" class="btn">
Dashboard
</a>


<h2>
💳 Fine Payment
</h2>



<img src="gpay_qr.png.png" class="qr">



<table>


<tr>

<th>Book</th>

<th>Fine</th>

<th>Status</th>

<th>Action</th>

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

₹ <?php echo $row['fine']; ?>

</td>


<td>

<?php echo $row['payment_status']; ?>

</td>


<td>


<a class="btn"

href="payment_request.php?id=<?php echo $row['id']; ?>">

Paid

</a>


</td>


</tr>


<?php

}

?>


</table>



</div>


</body>

</html>