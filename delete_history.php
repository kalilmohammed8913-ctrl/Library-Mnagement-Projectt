<?php

session_start();

include("db.php");


// =========================
// ADMIN LOGIN CHECK
// =========================

if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit();

}


// =========================
// DELETE HISTORY
// =========================

if (isset($_POST['delete_history'])) {

    $issue_id = intval(
        $_POST['issue_id'] ?? 0
    );


    if ($issue_id > 0) {


        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM issue_books WHERE id = ?"
        );


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "i",
                $issue_id
            );


            mysqli_stmt_execute($stmt);


            mysqli_stmt_close($stmt);

        }

    }

}


// =========================
// BACK TO HISTORY
// =========================

header("Location: history.php");

exit();

?>