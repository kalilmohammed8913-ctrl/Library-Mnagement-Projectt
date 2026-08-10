<?php

session_start();

include "db.php";


if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


$today = date("Y-m-d");


$sql = "SELECT 
        students.student_name,
        students.register_no,
        books.book_name,
        issue_books.issue_date,
        issue_books.due_date

        FROM issue_books

        JOIN students
        ON issue_books.student_id = students.id

        JOIN books
        ON issue_books.book_id = books.id

        WHERE issue_books.status='Issued'
        AND issue_books.due_date < '$today'";


$result = mysqli_query($conn,$sql);


?>


<!DOCTYPE html>
<html>

<head>

<title>Due Date Report</title>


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


<a href="dashboard.php" class="btn">
← Dashboard
</a>


<h2>
Overdue Books Report
</h2>



<table>


<tr>

<th>Student</th>

<th>Register No</th>

<th>Book</th>

<th>Issue Date</th>

<th>Due Date</th>

<th>Late Days</th>

<th>Fine</th>

</tr>



<?php


while($row=mysqli_fetch_assoc($result))

{


$date1 = new DateTime($row['due_date']);

$date2 = new DateTime($today);


$days = $date1->diff($date2)->days;


$fine = $days * 5;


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
<?php echo $row['issue_date']; ?>
</td>


<td>
<?php echo $row['due_date']; ?>
</td>


<td>
<?php echo $days; ?>
</td>


<td>
₹ <?php echo $fine; ?>
</td>


</tr>


<?php

}

?>


</table>


</div>


</body>

</html>