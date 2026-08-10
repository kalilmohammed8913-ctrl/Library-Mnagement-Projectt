<?php

session_start();

include "db.php";


if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


$id = $_GET['id'];


// Student Details

$student = mysqli_fetch_assoc(

mysqli_query(
$conn,
"SELECT * FROM students WHERE id='$id'"
)

);



// Issued Books

$books = mysqli_query(

$conn,

"SELECT 

books.book_name,
issue_books.issue_date,
issue_books.due_date,
issue_books.status,
issue_books.fine

FROM issue_books

JOIN books

ON issue_books.book_id = books.id

WHERE issue_books.student_id='$id'"

);



?>


<!DOCTYPE html>

<html>

<head>

<title>Student Profile</title>


<style>

body{

font-family:Arial;
background:#f4f6f9;

}


.container{

width:90%;
margin:30px auto;

}


.card{

background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px #ccc;

}


table{

width:100%;
background:white;
border-collapse:collapse;
margin-top:20px;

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


<a href="view_students.php" class="btn">
Back
</a>


<h2>Student Profile</h2>


<div class="card">


<h3>
<?php echo $student['student_name']; ?>
</h3>


<p>
Register No :
<?php echo $student['register_no']; ?>
</p>


<p>
Department :
<?php echo $student['department']; ?>
</p>


<p>
Phone :
<?php echo $student['phone']; ?>
</p>


<p>
Email :
<?php echo $student['email']; ?>
</p>


</div>



<h2>
Book History
</h2>



<table>


<tr>

<th>Book</th>

<th>Issue Date</th>

<th>Due Date</th>

<th>Status</th>

<th>Fine</th>


</tr>



<?php


while($row=mysqli_fetch_assoc($books))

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