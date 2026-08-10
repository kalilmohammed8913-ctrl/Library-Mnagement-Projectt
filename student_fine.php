<?php

session_start();

include "db.php";


if(!isset($_SESSION['student_id']))
{
    header("Location: student_login.php");
    exit();
}


$student_id = $_SESSION['student_id'];


$sql = "SELECT issue_books.*, books.book_name
        FROM issue_books
        JOIN books 
        ON issue_books.book_id = books.id
        WHERE issue_books.student_id='$student_id'";


$result = mysqli_query($conn,$sql);


?>


<!DOCTYPE html>
<html>

<head>

<title>My Fine Details</title>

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
    box-shadow:0 0 10px #ccc;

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

    display:inline-block;
    background:#007bff;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;

}


.paid{

    color:green;
    font-weight:bold;

}


.pending{

    color:red;
    font-weight:bold;

}


</style>

</head>


<body>


<div class="container">


<a href="student_dashboard.php" class="btn">
← Dashboard
</a>


<h2>My Fine Details</h2>


<table>


<tr>

<th>Book</th>
<th>Issue Date</th>
<th>Due Date</th>
<th>Fine</th>
<th>Payment Status</th>
<th>Transaction ID</th>
<th>Payment Date</th>

</tr>



<?php


while($row=mysqli_fetch_assoc($result))
{


$today = date("Y-m-d");

$due = $row['due_date'];


$fine = 0;


if($today > $due)
{

$date1 = new DateTime($due);
$date2 = new DateTime($today);

$days = $date1->diff($date2)->days;

$fine = $days * 5;

}


$status = $row['payment_status'] ?? "Pending";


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
₹ <?php echo $fine; ?>
</td>


<td>

<?php

if($status=="Paid")
{
    echo "<span class='paid'>Paid</span>";
}
else
{
    echo "<span class='pending'>Pending</span>";
}

?>

</td>


<td>
<?php echo $row['transaction_id'] ?? "-"; ?>
</td>


<td>
<?php echo $row['payment_date'] ?? "-"; ?>
</td>


</tr>


<?php

}


?>


</table>


</div>


</body>

</html>