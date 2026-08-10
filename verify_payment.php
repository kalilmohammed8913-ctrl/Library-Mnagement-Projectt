<?php

session_start();
include("db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['verify_payment'])) {

    $issue_id = intval($_POST['issue_id']);

    $sql = "
        UPDATE issue_books
        SET
            payment_status = 'Paid',
            payment_date = CURDATE(),
            payment_method = 'GPay'
        WHERE id = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $issue_id);

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        header("Location: history.php?verified=1");
        exit();

    } else {

        $error = mysqli_error($conn);

        mysqli_stmt_close($stmt);

        die("Verification Error: " . $error);
    }
}

header("Location: history.php");
exit();

?>