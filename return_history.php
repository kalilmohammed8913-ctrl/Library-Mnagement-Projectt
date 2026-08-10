<?php

session_start();
include("db.php");

if (
    !isset($_SESSION['admin']) ||
    $_SESSION['role'] != "admin"
) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Return History</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:#f4f6f9;
}

.navbar{
    background:#1e293b;
    color:white;
    padding:18px 35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.back{
    background:#2563eb;
    color:white;
    text-decoration:none;
    padding:9px 15px;
    border-radius:6px;
}

.container{
    width:95%;
    margin:30px auto;
}

.box{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(0,0,0,.08);
    overflow-x:auto;
}

h1{
    color:#1e293b;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1000px;
}

th{
    background:#1e293b;
    color:white;
    padding:12px;
}

td{
    padding:11px;
    border-bottom:1px solid #e2e8f0;
}

.paid{
    color:#15803d;
    font-weight:bold;
}

.type{
    font-weight:bold;
}

</style>

</head>

<body>

<div class="navbar">

<h2>
🕘 Return History
</h2>

<a
    href="dashboard.php"
    class="back"
>
← Dashboard
</a>

</div>


<div class="container">

<div class="box">

<h1>
📋 Return History
</h1>


<table>

<tr>

<th>Student</th>
<th>Book</th>
<th>Issue Date</th>
<th>Due Date</th>
<th>Return Date</th>
<th>Fine</th>
<th>Payment Status</th>
<th>Payment Method</th>
<th>Returned By</th>
<th>Return Type</th>

</tr>


<?php

$sql = "
SELECT
    issue_books.issue_date,
    issue_books.due_date,
    issue_books.return_date,
    issue_books.fine,
    issue_books.payment_status,
    issue_books.payment_method,
    issue_books.returned_by,
    issue_books.return_type,

    students.student_name,

    books.book_name

FROM issue_books

INNER JOIN students
ON issue_books.student_id = students.id

INNER JOIN books
ON issue_books.book_id = books.id

WHERE issue_books.return_date IS NOT NULL

ORDER BY issue_books.return_date DESC
";

$result = mysqli_query($conn, $sql);


if (mysqli_num_rows($result) > 0) {

while ($row = mysqli_fetch_assoc($result)) {

?>

<tr>

<td>
<?php echo htmlspecialchars($row['student_name']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['book_name']); ?>
</td>

<td>
<?php echo $row['issue_date']; ?>
</td>

<td>
<?php echo $row['due_date']; ?>
</td>

<td>
<?php echo $row['return_date']; ?>
</td>

<td>

<?php

echo "₹" .
number_format(
    $row['fine'],
    2
);

?>

</td>

<td class="paid">

<?php

echo htmlspecialchars(
    $row['payment_status']
);

?>

</td>

<td>

<?php

echo $row['payment_method']
    ? htmlspecialchars($row['payment_method'])
    : "-";

?>

</td>

<td>

<?php

echo $row['returned_by']
    ? htmlspecialchars($row['returned_by'])
    : "-";

?>

</td>

<td class="type">

<?php

echo $row['return_type']
    ? htmlspecialchars($row['return_type'])
    : "-";

?>

</td>

</tr>

<?php

}

} else {

?>

<tr>

<td
    colspan="10"
    style="text-align:center;padding:25px;"
>

No return history available.

</td>

</tr>

<?php

}

?>

</table>

</div>

</div>

</body>

</html>