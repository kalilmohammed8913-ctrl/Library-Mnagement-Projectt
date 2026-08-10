<?php

session_start();

include("db.php");


// ==========================================
// ADMIN LOGIN CHECK
// ==========================================

if (!isset($_SESSION['admin'])) {

    header("Location: login.php");
    exit();

}


// ==========================================
// GET CURRENTLY ISSUED BOOKS
// ==========================================

$sql = "

SELECT

    issue_books.id,

    books.book_name,

    books.author_name,

    students.student_name,

    students.register_no,

    students.department,

    issue_books.issue_date,

    issue_books.due_date

FROM issue_books

INNER JOIN books

ON issue_books.book_id = books.id

INNER JOIN students

ON issue_books.student_id = students.id

WHERE issue_books.return_date IS NULL

ORDER BY issue_books.due_date ASC

";


$result = mysqli_query(
    $conn,
    $sql
);


?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
Issued Books - Library Management
</title>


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


/* ==========================================
   NAVBAR
   ========================================== */

.navbar {

    background: #1e293b;

    color: white;

    padding: 18px 35px;

    display: flex;

    justify-content: space-between;

    align-items: center;

}


.navbar h2 {

    font-size: 23px;

}


.back-btn {

    background: #2563eb;

    color: white;

    text-decoration: none;

    padding: 9px 18px;

    border-radius: 6px;

    font-size: 14px;

}


.back-btn:hover {

    background: #1d4ed8;

}


/* ==========================================
   CONTAINER
   ========================================== */

.container {

    width: 94%;

    margin: 30px auto;

}


/* ==========================================
   TITLE
   ========================================== */

.title {

    margin-bottom: 20px;

}


.title h1 {

    color: #1e293b;

    margin-bottom: 5px;

}


.title p {

    color: #64748b;

}


/* ==========================================
   TABLE BOX
   ========================================== */

.table-box {

    background: white;

    padding: 20px;

    border-radius: 12px;

    box-shadow:
        0 3px 12px rgba(0,0,0,0.08);

    overflow-x: auto;

}


/* ==========================================
   TABLE
   ========================================== */

table {

    width: 100%;

    border-collapse: collapse;

    min-width: 850px;

}


th {

    background: #1e293b;

    color: white;

    padding: 14px;

    text-align: left;

    font-size: 14px;

}


td {

    padding: 13px;

    border-bottom:
        1px solid #e2e8f0;

    color: #334155;

    font-size: 14px;

}


/* ==========================================
   DUE DATE
   ========================================== */

.due-date {

    color: #dc2626;

    font-weight: bold;

}


/* ==========================================
   EMPTY
   ========================================== */

.empty {

    text-align: center;

    padding: 35px;

    color: #64748b;

    font-size: 16px;

}


/* ==========================================
   MOBILE
   ========================================== */

@media(max-width:600px) {

    .navbar {

        padding: 15px 20px;

    }


    .navbar h2 {

        font-size: 18px;

    }


    .container {

        width: 90%;

    }

}

</style>

</head>


<body>


<!-- ==========================================
     NAVBAR
     ========================================== -->

<div class="navbar">


    <h2>

        📚 Library Management System

    </h2>


    <a
        href="dashboard.php"
        class="back-btn"
    >

        ← Dashboard

    </a>


</div>



<div class="container">


<!-- ==========================================
     TITLE
     ========================================== -->

<div class="title">


    <h1>

        📋 Currently Issued Books

    </h1>


    <p>

        Books currently issued to students

    </p>


</div>



<!-- ==========================================
     TABLE
     ========================================== -->

<div class="table-box">


<table>


<tr>

    <th>
        Book Name
    </th>

    <th>
        Author
    </th>

    <th>
        Student Name
    </th>

    <th>
        Register No
    </th>

    <th>
        Department
    </th>

    <th>
        Issue Date
    </th>

    <th>
        Due Date
    </th>

</tr>


<?php


if ($result && mysqli_num_rows($result) > 0) {


    while (
        $row =
        mysqli_fetch_assoc($result)
    ) {


        // --------------------------------------
        // Due date check
        // --------------------------------------

        $today =
            date("Y-m-d");

        $due_date =
            $row['due_date'];


        if ($due_date < $today) {

            $due_class =
                "due-date";

        } else {

            $due_class =
                "";

        }

?>


<tr>


    <td>

        <?php

        echo htmlspecialchars(
            $row['book_name']
        );

        ?>

    </td>


    <td>

        <?php

        echo htmlspecialchars(
            $row['author_name']
        );

        ?>

    </td>


    <td>

        <?php

        echo htmlspecialchars(
            $row['student_name']
        );

        ?>

    </td>


    <td>

        <?php

        echo htmlspecialchars(
            $row['register_no']
        );

        ?>

    </td>


    <td>

        <?php

        echo htmlspecialchars(
            $row['department']
        );

        ?>

    </td>


    <td>

        <?php

        echo htmlspecialchars(
            $row['issue_date']
        );

        ?>

    </td>


    <td
        class="<?php echo $due_class; ?>"
    >

        <?php

        echo htmlspecialchars(
            $row['due_date']
        );

        ?>


        <?php

        if ($due_date < $today) {

            echo " ⚠️";

        }

        ?>

    </td>


</tr>


<?php

    }


} else {

?>


<tr>

    <td
        colspan="7"
        class="empty"
    >

        ✅ No books are currently issued.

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
```
