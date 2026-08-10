<?php

session_start();

include("db.php");


if (!isset($_SESSION['student_id'])) {

    header("Location: login.php");
    exit();

}


$student_id = $_SESSION['student_id'];


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: student_dashboard.php");
    exit();

}


$issue_id = intval($_POST['issue_id'] ?? 0);

$transaction_id = trim($_POST['transaction_id'] ?? '');

$amount = intval($_POST['amount'] ?? 0);


if ($issue_id <= 0) {

    die("Invalid issue ID.");

}


if ($transaction_id == '') {

    header("Location: payment.php?id=" . $issue_id . "&error=Please enter UTR or Transaction ID");

    exit();

}


/*
    Verify issue belongs to logged-in student
*/

$sql = "
    SELECT id, fine, payment_status
    FROM issue_books
    WHERE id = ?
    AND student_id = ?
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

$issue = mysqli_fetch_assoc($result);


if (!$issue) {

    die("Invalid payment record.");

}


if ($issue['payment_status'] == "Paid") {

    die("This payment is already completed.");

}


if ($amount != intval($issue['fine'])) {

    die("Invalid payment amount.");

}


/*
    Check screenshot
*/

if (!isset($_FILES['payment_proof']) ||
    $_FILES['payment_proof']['error'] != 0) {

    header(
        "Location: payment.php?id=" .
        $issue_id .
        "&error=Please upload payment screenshot"
    );

    exit();

}


$file = $_FILES['payment_proof'];


/*
    File validation
*/

$allowed_types = [
    'image/jpeg',
    'image/png',
    'image/jpg',
    'image/webp'
];


if (!in_array($file['type'], $allowed_types)) {

    header(
        "Location: payment.php?id=" .
        $issue_id .
        "&error=Only JPG, PNG or WEBP images allowed"
    );

    exit();

}


/*
    Maximum 5 MB
*/

if ($file['size'] > 5 * 1024 * 1024) {

    header(
        "Location: payment.php?id=" .
        $issue_id .
        "&error=File size must be below 5 MB"
    );

    exit();

}


/*
    Create upload directory
*/

$upload_dir = "uploads/";

if (!is_dir($upload_dir)) {

    mkdir($upload_dir, 0777, true);

}


/*
    Generate unique filename
*/

$extension = strtolower(
    pathinfo($file['name'], PATHINFO_EXTENSION)
);


$new_filename =
    "payment_" .
    $issue_id .
    "_" .
    time() .
    "." .
    $extension;


$destination = $upload_dir . $new_filename;


/*
    Move file
*/

if (!move_uploaded_file(
    $file['tmp_name'],
    $destination
)) {

    header(
        "Location: payment.php?id=" .
        $issue_id .
        "&error=Unable to upload screenshot"
    );

    exit();

}


/*
    Save payment details
*/

$sql = "
    UPDATE issue_books
    SET
        payment_status = 'Pending Verification',
        payment_date = CURDATE(),
        payment_proof = ?,
        payment_method = ?
    WHERE id = ?
    AND student_id = ?
";


$payment_method = "Google Pay";


$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssii",
    $destination,
    $payment_method,
    $issue_id,
    $student_id
);


if (mysqli_stmt_execute($stmt)) {

    header(
        "Location: payment_success.php?id=" .
        $issue_id
    );

    exit();

} else {

    echo "Database error: " .
         mysqli_error($conn);

}

?>