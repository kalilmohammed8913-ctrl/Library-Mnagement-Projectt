<?php

include "db.php";
include "navbar.php";


$result = mysqli_query($conn,"

SELECT

issue_books.id,
students.student_name,
books.book_name,
issue_books.fine,
issue_books.payment_status,
issue_books.payment_proof,
issue_books.payment_date

FROM issue_books


JOIN students
ON issue_books.student_id = students.id


JOIN books
ON issue_books.book_id = books.id


WHERE issue_books.payment_proof IS NOT NULL

ORDER BY issue_books.id DESC

");


?>


<!DOCTYPE html>
<html>

<head>

<title>Payment Verification</title>


<style>

body{
font-family:Arial;
background:#f2f2f2;
}


.container{

width:95%;
margin:30px auto;
background:white;
padding:20px;
border-radius:10px;

}


table{

width:100%;
border-collapse:collapse;

}


th{

background:#007bff;
color:white;

}


th,td{

border:1px solid #ccc;
padding:10px;
text-align:center;

}


img{

width:100px;
height:100px;
object-fit:cover;

}


.btn{

background:green;
color:white;
padding:8px 15px;
border-radius:5px;
text-decoration:none;

}


</style>


</head>


<body>


<div class="container">


<h2>💳 Payment Verification</h2>


<table>


<tr>

<th>Student</th>
<th>Book</th>
<th>Fine</th>
<th>Screenshot</th>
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
<?php echo $row['book_name']; ?>
</td>


<td>
₹ <?php echo $row['fine']; ?>
</td>


<td>

<img src="uploads/<?php echo $row['payment_proof']; ?>">

</td>


<td>

<?php echo $row['payment_status']; ?>

</td>


<td>

<?php

if($row['payment_status']=="Pending")

{

?>

<a class="btn"
href="approve_payment.php?id=<?php echo $row['id']; ?>">

Approve

</a>


<?php

}

else
{

echo "Paid";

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