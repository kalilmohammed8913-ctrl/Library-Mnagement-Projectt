```php
<?php

session_start();

include("db.php");


// =====================================
// STUDENT LOGIN CHECK
// =====================================

if (!isset($_SESSION['student_id'])) {

    header("Location: student_login.php");

    exit();

}


$student_id =
    $_SESSION['student_id'];


// =====================================
// CHECK ISSUE ID
// =====================================

if (!isset($_GET['id'])) {

    header("Location: student_dashboard.php");

    exit();

}


$issue_id =
    intval($_GET['id']);


// =====================================
// GET BOOK ID
// =====================================

$stmt = mysqli_prepare(
    $conn,

    "SELECT book_id

     FROM issue_books

     WHERE id = ?

     AND student_id = ?

     AND return_date IS NULL"
);


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $issue_id,
    $student_id
);


mysqli_stmt_execute($stmt);


$result =
    mysqli_stmt_get_result($stmt);


$issue =
    mysqli_fetch_assoc($result);


mysqli_stmt_close($stmt);


// =====================================
// CHECK
// =====================================

if (!$issue) {

    echo "

    <script>

        alert(
            'Invalid book or book already returned.'
        );

        window.location =
            'student_dashboard.php';

    </script>

    ";

    exit();

}


$book_id =
    $issue['book_id'];


// =====================================
// RETURN DATE
// =====================================

$return_date =
    date("Y-m-d");


// =====================================
// UPDATE ISSUE
// =====================================

$stmt = mysqli_prepare(
    $conn,

    "UPDATE issue_books

     SET return_date = ?

     WHERE id = ?

     AND student_id = ?"
);


mysqli_stmt_bind_param(
    $stmt,
    "sii",
    $return_date,
    $issue_id,
    $student_id
);


$updated =
    mysqli_stmt_execute($stmt);


mysqli_stmt_close($stmt);


// =====================================
// UPDATE AVAILABLE BOOKS
// =====================================

if ($updated) {


    $stmt = mysqli_prepare(
        $conn,

        "UPDATE books

         SET available =
             available + 1

         WHERE id = ?"
    );


    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $book_id
    );


    mysqli_stmt_execute($stmt);


    mysqli_stmt_close($stmt);


    echo "

    <script>

        alert(
            'Book returned successfully!'
        );

        window.location =
            'student_dashboard.php';

    </script>

    ";

    exit();


} else {


    echo "

    <script>

        alert(
            'Unable to return book.'
        );

        window.location =
            'student_dashboard.php';

    </script>

    ";

    exit();

}

?>
```
