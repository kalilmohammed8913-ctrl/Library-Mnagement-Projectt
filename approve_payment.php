<?php

session_start();

include "db.php";


if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}



$message="";


// Approve Payment

if(isset($_GET['paid_id']))
{

$id=$_GET['paid_id'];



mysqli_query(

$conn,

"UPDATE issue_books

SET payment_status='Paid'

WHERE id='$id'"

);



$message="Payment Approved Successfully";

}



// Show Pending Payments


$result=mysqli_query(

$conn,

"SELECT

issue_books.id,

students.student_name,

students.register_no,

books.book_name,

issue_books.fine,

issue_books.payment_status


FROM issue_books


JOIN students

ON issue_books.student_id=students.id


JOIN books

ON issue_books.book_id=books.id


WHERE issue_books.payment_status='Pending Verification'"

);



?>


<!DOCTYPE html>

<html>

<head>


<title>Payment Verification</title>


<style>


body{

font-family:Arial;

background:#f4f6f9;

}



.container{

width:90%;

margin:30px auto;

}



table{

width:100%;

background:white;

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



.back{

background:#007bff;

}



</style>


</head>



<body>



<div class="container">



<a href="dashboard.php" class="btn back">

← Dashboard

</a>



<h2>

💳 Payment Verification

</h2>



<?php

if($message!="")
{

echo "<h3 style='color:green'>$message</h3>";

}

?>



<table>


<tr>

<th>Student</th>

<th>Register No</th>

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

<?php echo $row['student_name']; ?>

</td>


<td>

<?php echo $row['register_no']; ?>

</td>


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

href="admin_payment.php?paid_id=<?php echo $row['id']; ?>">

Approve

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