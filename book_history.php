<?php
session_start();

include "db.php";

if(!isset($_SESSION['student_id']))
{
    header("Location: student_login.php");
    exit();
}

include "student_navbar.php";

$student_id = $_SESSION['student_id'];

$sql = mysqli_query($conn,"
SELECT
books.book_name,
books.author_name,
issue_books.issue_date,
issue_books.due_date,
issue_books.return_date,
issue_books.fine,
issue_books.status,
issue_books.payment_status

FROM issue_books

INNER JOIN books
ON issue_books.book_id = books.id

WHERE issue_books.student_id='$student_id'

ORDER BY issue_books.id DESC
");
?>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-success text-white">
<h4>📖 Book History</h4>
</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>
<th>S.No</th>
<th>Book</th>
<th>Author</th>
<th>Issue Date</th>
<th>Due Date</th>
<th>Return Date</th>
<th>Fine</th>
<th>Payment</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php

$i=1;

if(mysqli_num_rows($sql)>0)
{
while($row=mysqli_fetch_assoc($sql))
{

?>

<tr>

<td><?php echo $i++; ?></td>

<td><?php echo $row['book_name']; ?></td>

<td><?php echo $row['author_name']; ?></td>

<td><?php echo $row['issue_date']; ?></td>

<td><?php echo $row['due_date']; ?></td>

<td>
<?php
echo ($row['return_date'] != NULL) ? $row['return_date'] : "-";
?>
</td>

<td>₹ <?php echo $row['fine']; ?></td>

<td>

<?php

if($row['payment_status']=="Paid")
{
echo "<span class='badge bg-success'>Paid</span>";
}
else
{
echo "<span class='badge bg-warning text-dark'>Pending</span>";
}

?>

</td>

<td>

<?php

if($row['status']=="Issued")
{
echo "<span class='badge bg-primary'>Issued</span>";
}
else
{
echo "<span class='badge bg-secondary'>Returned</span>";
}

?>

</td>

</tr>

<?php

}
}
else
{

?>

<tr>

<td colspan="9" class="text-center text-danger">
No History Found
</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>