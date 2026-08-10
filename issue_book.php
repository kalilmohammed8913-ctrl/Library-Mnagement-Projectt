```php
<?php

session_start();
include("db.php");

/* ADMIN LOGIN CHECK */

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";


/* ISSUE BOOK */

if (isset($_POST['issue_book'])) {

    $student_id = intval($_POST['student_id']);
    $book_id = intval($_POST['book_id']);
    $issue_date = $_POST['issue_date'];
    $due_date = $_POST['due_date'];

    /* CHECK STUDENT */

    $student_check = mysqli_prepare(
        $conn,
        "SELECT id FROM students WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $student_check,
        "i",
        $student_id
    );

    mysqli_stmt_execute($student_check);

    $student_result =
        mysqli_stmt_get_result($student_check);


    if (mysqli_num_rows($student_result) == 0) {

        $error = "Invalid student selected.";

    }
    else {

        /* CHECK BOOK */

        $book_check = mysqli_prepare(
            $conn,
            "SELECT id, book_name, available
             FROM books
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $book_check,
            "i",
            $book_id
        );

        mysqli_stmt_execute($book_check);

        $book_result =
            mysqli_stmt_get_result($book_check);

        $book = mysqli_fetch_assoc($book_result);


        if (!$book) {

            $error = "Book not found.";

        }
        else if ($book['available'] <= 0) {

            $error = "This book is not available.";

        }
        else {

            /*
             CHECK WHETHER SAME STUDENT
             ALREADY HAS THIS BOOK
            */

            $already = mysqli_prepare(
                $conn,
                "SELECT id
                 FROM issue_books
                 WHERE student_id = ?
                 AND book_id = ?
                 AND return_date IS NULL"
            );

            mysqli_stmt_bind_param(
                $already,
                "ii",
                $student_id,
                $book_id
            );

            mysqli_stmt_execute($already);

            $already_result =
                mysqli_stmt_get_result($already);


            if (mysqli_num_rows($already_result) > 0) {

                $error =
                    "This student already has this book.";

            }
            else {

                /* INSERT ISSUE RECORD */

                $insert = mysqli_prepare(
                    $conn,
                    "INSERT INTO issue_books
                    (
                        student_id,
                        book_id,
                        issue_date,
                        due_date,
                        fine,
                        status,
                        payment_status
                    )
                    VALUES
                    (?, ?, ?, ?, 0, 'Issued', 'Pending')"
                );

                mysqli_stmt_bind_param(
                    $insert,
                    "iiss",
                    $student_id,
                    $book_id,
                    $issue_date,
                    $due_date
                );


                if (mysqli_stmt_execute($insert)) {

                    /* REDUCE AVAILABLE BOOK COUNT */

                    $update = mysqli_prepare(
                        $conn,
                        "UPDATE books
                         SET available = available - 1
                         WHERE id = ?
                         AND available > 0"
                    );

                    mysqli_stmt_bind_param(
                        $update,
                        "i",
                        $book_id
                    );

                    mysqli_stmt_execute($update);


                    $message =
                        "Book issued successfully!";

                }
                else {

                    $error =
                        "Book issue failed: "
                        . mysqli_error($conn);

                }

            }

        }

    }

}


/* GET STUDENTS */

$students = mysqli_query(
    $conn,
    "SELECT id, student_name, register_no
     FROM students
     ORDER BY student_name ASC"
);


/* GET AVAILABLE BOOKS */

$books = mysqli_query(
    $conn,
    "SELECT id, book_name, author_name, available
     FROM books
     WHERE available > 0
     ORDER BY book_name ASC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Issue Book - Library Management</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6f9;
}

/* NAVBAR */

.navbar {
    background: #1e293b;
    color: white;
    padding: 18px 35px;

    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar h2 {
    font-size: 22px;
}

.back {
    background: #2563eb;
    color: white;
    text-decoration: none;
    padding: 9px 16px;
    border-radius: 6px;
}

.back:hover {
    background: #1d4ed8;
}


/* CONTAINER */

.container {
    width: 90%;
    max-width: 700px;
    margin: 40px auto;
}


/* CARD */

.card {
    background: white;
    padding: 30px;

    border-radius: 12px;

    box-shadow:
        0 3px 12px rgba(0,0,0,0.08);
}

.card h1 {
    color: #1e293b;
    margin-bottom: 8px;
}

.card p {
    color: #64748b;
    margin-bottom: 25px;
}


/* FORM */

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;

    font-weight: bold;
    color: #334155;
}

.form-group select,
.form-group input {

    width: 100%;

    padding: 12px;

    border: 1px solid #cbd5e1;

    border-radius: 7px;

    font-size: 15px;

    background: white;
}

.form-group select:focus,
.form-group input:focus {

    outline: none;

    border-color: #2563eb;
}


/* BUTTON */

.issue-btn {

    width: 100%;

    padding: 13px;

    border: none;

    border-radius: 7px;

    background: #2563eb;

    color: white;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;
}

.issue-btn:hover {

    background: #1d4ed8;

}


/* SUCCESS */

.success {

    background: #dcfce7;

    color: #166534;

    padding: 13px;

    border-radius: 7px;

    margin-bottom: 20px;

    font-weight: bold;
}


/* ERROR */

.error {

    background: #fee2e2;

    color: #991b1b;

    padding: 13px;

    border-radius: 7px;

    margin-bottom: 20px;

    font-weight: bold;
}


/* BOOK INFO */

.book-info {

    margin-top: 5px;

    color: #64748b;

    font-size: 13px;
}


/* MOBILE */

@media(max-width:600px) {

    .navbar {
        padding: 15px 20px;
    }

    .navbar h2 {
        font-size: 18px;
    }

    .container {
        width: 92%;
    }

    .card {
        padding: 22px;
    }

}

</style>

</head>


<body>


<!-- NAVBAR -->

<div class="navbar">

    <h2>
        📚 Issue Book
    </h2>

    <a href="dashboard.php" class="back">
        ← Dashboard
    </a>

</div>


<!-- MAIN -->

<div class="container">

    <div class="card">

        <h1>
            📖 Issue Book
        </h1>

        <p>
            Select a student, book and due date
        </p>


        <?php if ($message != "") { ?>

            <div class="success">

                ✅
                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>


        <?php if ($error != "") { ?>

            <div class="error">

                ❌
                <?php echo htmlspecialchars($error); ?>

            </div>

        <?php } ?>


        <form method="POST">


            <!-- STUDENT -->

            <div class="form-group">

                <label>
                    👨‍🎓 Select Student
                </label>

                <select
                    name="student_id"
                    required
                >

                    <option value="">
                        -- Select Student --
                    </option>


                    <?php

                    if ($students) {

                        while (
                            $student =
                            mysqli_fetch_assoc($students)
                        ) {

                    ?>

                        <option
                            value="<?php
                            echo $student['id'];
                            ?>"
                        >

                            <?php

                            echo htmlspecialchars(
                                $student['student_name']
                            );

                            echo
                            " - Reg No: "
                            .
                            htmlspecialchars(
                                $student['register_no']
                            );

                            ?>

                        </option>

                    <?php

                        }

                    }

                    ?>

                </select>

            </div>


            <!-- BOOK -->

            <div class="form-group">

                <label>
                    📚 Select Book
                </label>

                <select
                    name="book_id"
                    required
                >

                    <option value="">
                        -- Select Book --
                    </option>


                    <?php

                    if ($books) {

                        while (
                            $book =
                            mysqli_fetch_assoc($books)
                        ) {

                    ?>

                        <option
                            value="<?php
                            echo $book['id'];
                            ?>"
                        >

                            <?php

                            echo htmlspecialchars(
                                $book['book_name']
                            );

                            echo
                            " - Available: "
                            .
                            $book['available'];

                            ?>

                        </option>

                    <?php

                        }

                    }

                    ?>

                </select>

            </div>


            <!-- ISSUE DATE -->

            <div class="form-group">

                <label>
                    📅 Issue Date
                </label>

                <input
                    type="date"
                    name="issue_date"
                    value="<?php
                    echo date('Y-m-d');
                    ?>"
                    required
                >

            </div>


            <!-- DUE DATE -->

            <div class="form-group">

                <label>
                    📅 Due Date
                </label>

                <input
                    type="date"
                    name="due_date"
                    value="<?php
                    echo date(
                        'Y-m-d',
                        strtotime('+15 days')
                    );
                    ?>"
                    required
                >

                <div class="book-info">

                    Default due date is 15 days
                    after issue date.

                </div>

            </div>


            <!-- SUBMIT -->

            <button
                type="submit"
                name="issue_book"
                class="issue-btn"
            >

                📖 Issue Book

            </button>


        </form>

    </div>

</div>


</body>

</html>

