<?php
session_start();
include("db.php");

if (!isset($_SESSION['admin']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";

if (isset($_POST['return_book'])) {

    $issue_id = intval($_POST['issue_id']);
    $payment_method = $_POST['payment_method'];

    if ($payment_method != "GPay" && $payment_method != "Cash") {
        $error = "Please select GPay or Cash.";
    } else {

        $stmt = mysqli_prepare($conn,
            "SELECT book_id, due_date
             FROM issue_books
             WHERE id = ?
             AND return_date IS NULL"
        );

        mysqli_stmt_bind_param($stmt, "i", $issue_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $issue = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if (!$issue) {

            $error = "Invalid book or book already returned.";

        } else {

            $book_id = $issue['book_id'];

            $today = new DateTime(date("Y-m-d"));
            $due_date = new DateTime($issue['due_date']);

            $fine = 0;

            if ($today > $due_date) {

                $days = $due_date->diff($today)->days;

                $fine = $days * 5;
            }

            $return_date = date("Y-m-d");
            $returned_by = $_SESSION['admin'];

            if ($fine > 0) {
                $payment_status = "Paid";
            } else {
                $payment_status = "No Fine";
                $payment_method = NULL;
            }

            $return_type = "Admin";

            $stmt = mysqli_prepare($conn,
                "UPDATE issue_books
                 SET return_date = ?,
                     fine = ?,
                     status = 'Returned',
                     payment_status = ?,
                     payment_date = ?,
                     payment_method = ?,
                     returned_by = ?,
                     return_type = ?
                 WHERE id = ?
                 AND return_date IS NULL"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sdsssssi",
                $return_date,
                $fine,
                $payment_status,
                $return_date,
                $payment_method,
                $returned_by,
                $return_type,
                $issue_id
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                $stmt = mysqli_prepare($conn,
                    "UPDATE books
                     SET available = available + 1
                     WHERE id = ?"
                );

                mysqli_stmt_bind_param($stmt, "i", $book_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $message =
                    "Book returned successfully! Fine: ₹"
                    . number_format($fine, 2)
                    . " | Payment: "
                    . ($fine > 0 ? $payment_method : "No Fine");

            } else {

                $error = mysqli_error($conn);
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Return Book</title>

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
}

h1{
    color:#1e293b;
    margin-bottom:20px;
}

.success{
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:7px;
    margin-bottom:20px;
}

.error{
    background:#fee2e2;
    color:#b91c1c;
    padding:12px;
    border-radius:7px;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1e293b;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #e2e8f0;
}

select{
    padding:8px;
    border:1px solid #cbd5e1;
    border-radius:6px;
}

button{
    background:#2563eb;
    color:white;
    border:0;
    padding:9px 15px;
    border-radius:6px;
    cursor:pointer;
}

</style>

</head>

<body>

<div class="navbar">

<h2>🔄 Admin Return Book</h2>

<a href="dashboard.php" class="back">
← Dashboard
</a>

</div>

<div class="container">

<div class="box">

<h1>Return Issued Book</h1>

<?php if ($message != "") { ?>

<div class="success">
<?php echo htmlspecialchars($message); ?>
</div>

<?php } ?>

<?php if ($error != "") { ?>

<div class="error">
<?php echo htmlspecialchars($error); ?>
</div>

<?php } ?>

<table>

<tr>
<th>Student</th>
<th>Book</th>
<th>Issue Date</th>
<th>Due Date</th>
<th>Payment</th>
<th>Action</th>
</tr>

<?php

$sql = "
SELECT
    issue_books.id,
    issue_books.issue_date,
    issue_books.due_date,
    students.student_name,
    books.book_name
FROM issue_books
INNER JOIN students
ON issue_books.student_id = students.id
INNER JOIN books
ON issue_books.book_id = books.id
WHERE issue_books.return_date IS NULL
ORDER BY issue_books.due_date ASC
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

<form method="POST">

<input
    type="hidden"
    name="issue_id"
    value="<?php echo $row['id']; ?>"
>

<select name="payment_method" required>

<option value="">
Select
</option>

<option value="GPay">
GPay
</option>

<option value="Cash">
Cash
</option>

</select>

</td>

<td>

<button
    type="submit"
    name="return_book"
>
🔄 Return
</button>

</form>

</td>

</tr>

<?php

}

} else {

?>

<tr>

<td colspan="6" style="text-align:center;padding:25px;">
No active issued books.
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>