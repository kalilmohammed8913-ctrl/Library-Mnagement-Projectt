<?php

session_start();

include "db.php";


if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}


$student_id = $_SESSION['student_id'];



$sql = "

SELECT

books.book_name,

issue_books.issue_date,

issue_books.due_date,

issue_books.return_date,

issue_books.status,

issue_books.fine


FROM issue_books


JOIN books

ON issue_books.book_id = books.id


WHERE issue_books.student_id='$student_id'


ORDER BY issue_books.id DESC

";



$result = mysqli_query($conn,$sql);



?>


<!DOCTYPE html>

<html>

<head>

<title>My Book History</title>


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


<a href="student_dashboard.php" class="btn">
← Dashboard
</a>


<h2>
📚 My Book History
</h2>



<table>


<tr>

<th>Book Name</th>

<th>Issue Date</th>

<th>Due Date</th>

<th>Return Date</th>

<th>Status</th>

<th>Fine</th>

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

<?php echo $row['issue_date']; ?>

</td>


<td>

<?php echo $row['due_date']; ?>

</td>


<td>

<?php echo $row['return_date'] ?? "-"; ?>

</td>


<td>

<?php echo $row['status']; ?>

</td>


<td>

₹ <?php echo $row['fine'] ?? 0; ?>

</td>


</tr>


<?php

}

?>


</table>


</div>


</body>

</html>