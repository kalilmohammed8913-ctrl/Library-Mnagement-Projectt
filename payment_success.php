<?php

session_start();

include("db.php");


if (!isset($_SESSION['student_id'])) {

    header("Location: login.php");
    exit();

}


$student_id = $_SESSION['student_id'];

$issue_id = intval($_GET['id'] ?? 0);


$sql = "
    SELECT
        i.id,
        i.fine,
        i.payment_status,
        i.payment_date,
        b.title
    FROM issue_books i
    LEFT JOIN books b
        ON i.book_id = b.id
    WHERE i.id = ?
    AND i.student_id = ?
";


$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $issue_id,
    $student_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);


if (!$data) {

    die("Payment record not found.");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Payment Submitted</title>

<style>

body {

    margin: 0;

    font-family: Arial;

    background: #f1f5f9;

}

.box {

    width: 90%;

    max-width: 550px;

    margin: 100px auto;

    background: white;

    padding: 40px;

    text-align: center;

    border-radius: 15px;

    box-shadow:
        0 8px 25px
        rgba(0,0,0,0.1);

}

.success {

    font-size: 60px;

}

h1 {

    color: #15803d;

}

.amount {

    font-size: 25px;

    font-weight: bold;

    margin: 20px;

}

.status {

    background: #fef3c7;

    color: #92400e;

    padding: 15px;

    border-radius: 10px;

}

button {

    margin-top: 25px;

    padding: 13px 25px;

    border: none;

    border-radius: 8px;

    background: #2563eb;

    color: white;

    cursor: pointer;

}

</style>

</head>

<body>


<div class="box">

<div class="success">

✅

</div>


<h1>

Payment Submitted!

</h1>


<p>

Book:

<strong>

<?php echo htmlspecialchars($data['title']); ?>

</strong>

</p>


<div class="amount">

₹<?php echo number_format($data['fine']); ?>

</div>


<div class="status">

Payment Status:

<strong>

<?php echo htmlspecialchars($data['payment_status']); ?>

</strong>

<br><br>

Admin verification pending.

</div>


<button onclick="location.href='student_dashboard.php'">

Back to Dashboard

</button>


</div>


</body>

</html>