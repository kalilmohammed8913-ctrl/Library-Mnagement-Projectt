<?php

session_start();

include "db.php";


/* =========================================
   ADMIN LOGIN CHECK
========================================= */

if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit();

}


/* =========================================
   DASHBOARD COUNTS
========================================= */

/* TOTAL BOOKS */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM books"
);

$row = mysqli_fetch_assoc($result);

$total_books = $row['total'];


/* AVAILABLE BOOKS */

$result = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(available),0) AS total
     FROM books"
);

$row = mysqli_fetch_assoc($result);

$available_books = $row['total'];


/* TOTAL STUDENTS */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM students"
);

$row = mysqli_fetch_assoc($result);

$total_students = $row['total'];


/* ISSUED BOOKS */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM issue_books
     WHERE status = 'Issued'"
);

$row = mysqli_fetch_assoc($result);

$issued_books = $row['total'];

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Admin Dashboard
</title>


<style>

/* =========================================
   RESET
========================================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


/* =========================================
   BODY
========================================= */

body {

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    background:
        linear-gradient(
            135deg,
            #eef2ff,
            #f8fafc
        );

    min-height: 100vh;

    color: #1e293b;

}


/* =========================================
   HEADER
========================================= */

.header {

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );

    color: white;

    padding: 22px 35px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow:
        0 4px 15px
        rgba(0,0,0,0.15);

}


.header h2 {

    font-size: 25px;

}


.logout {

    text-decoration: none;

    background: white;

    color: #dc2626;

    padding: 10px 18px;

    border-radius: 8px;

    font-weight: bold;

    transition: 0.3s;

}


.logout:hover {

    background: #fee2e2;

}


/* =========================================
   MAIN
========================================= */

.container {

    max-width: 1200px;

    margin: auto;

    padding: 35px 25px;

}


.container h1 {

    font-size: 32px;

    margin-bottom: 8px;

}


.container > p {

    color: #64748b;

    margin-bottom: 30px;

    font-size: 16px;

}


/* =========================================
   STAT CARDS
========================================= */

.stats {

    display: grid;

    grid-template-columns:
        repeat(
            4,
            1fr
        );

    gap: 20px;

    margin-bottom: 35px;

}


.card {

    background: white;

    padding: 25px;

    border-radius: 15px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

    text-align: center;

    transition: 0.3s;

}


.card:hover {

    transform:
        translateY(-5px);

    box-shadow:
        0 10px 25px
        rgba(0,0,0,0.12);

}


.card h3 {

    color: #475569;

    font-size: 17px;

    margin-bottom: 12px;

}


.card h2 {

    color: #2563eb;

    font-size: 32px;

}


/* =========================================
   MENU SECTION
========================================= */

.menu-title {

    font-size: 24px;

    margin-bottom: 20px;

}


.menu {

    display: grid;

    grid-template-columns:
        repeat(
            3,
            1fr
        );

    gap: 18px;

}


/* =========================================
   MENU BUTTON
========================================= */

.menu-btn {

    text-decoration: none;

    background: white;

    color: #1e293b;

    padding: 20px;

    border-radius: 12px;

    font-size: 16px;

    font-weight: bold;

    text-align: center;

    border:
        1px solid #e2e8f0;

    box-shadow:
        0 4px 12px
        rgba(0,0,0,0.06);

    transition: 0.3s;

}


.menu-btn:hover {

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #4f46e5
        );

    color: white;

    transform:
        translateY(-4px);

    box-shadow:
        0 8px 20px
        rgba(37,99,235,0.25);

}


/* =========================================
   MOBILE
========================================= */

@media(max-width:900px) {

    .stats {

        grid-template-columns:
            repeat(
                2,
                1fr
            );

    }


    .menu {

        grid-template-columns:
            repeat(
                2,
                1fr
            );

    }

}


@media(max-width:600px) {

    .header {

        padding: 18px;

    }


    .header h2 {

        font-size: 19px;

    }


    .container {

        padding: 25px 15px;

    }


    .container h1 {

        font-size: 26px;

    }


    .stats {

        grid-template-columns:
            1fr;

    }


    .menu {

        grid-template-columns:
            1fr;

    }

}

</style>

</head>


<body>


<!-- =========================================
     HEADER
========================================= -->

<div class="header">


    <h2>

        📚 Gnanamani College Of Technology Library Management System

    </h2>


    <a
        href="logout.php"
        class="logout"
    >

        Logout

    </a>


</div>



<!-- =========================================
     MAIN CONTAINER
========================================= -->

<div class="container">


    <h1>

        Admin Dashboard

    </h1>


    <p>

        Welcome To All

    </p>



    <!-- =====================================
         STATISTICS
    ====================================== -->

    <div class="stats">


        <!-- TOTAL BOOKS -->

        <div class="card">


            <h3>

                📚 Total Books

            </h3>


            <h2>

                <?php

                echo $total_books;

                ?>

            </h2>


        </div>



        <!-- AVAILABLE BOOKS -->

        <div class="card">


            <h3>

                ✅ Available Books

            </h3>


            <h2>

                <?php

                echo $available_books;

                ?>

            </h2>


        </div>



        <!-- STUDENTS -->

        <div class="card">


            <h3>

                👨‍🎓 Total Students

            </h3>


            <h2>

                <?php

                echo $total_students;

                ?>

            </h2>


        </div>



        <!-- ISSUED BOOKS -->

        <div class="card">


            <h3>

                📖 Issued Books

            </h3>


            <h2>

                <?php

                echo $issued_books;

                ?>

            </h2>


        </div>


    </div>



    <!-- =====================================
         MENU
    ====================================== -->

    <h2 class="menu-title">

        Library Management

    </h2>



    <div class="menu">


        <!-- ADD BOOK -->

        <a
            href="add_book.php"
            class="menu-btn"
        >

            ➕ Add Book

        </a>



        <!-- VIEW BOOKS -->

        <a
            href="view_books.php"
            class="menu-btn"
        >

            📚 View All Books

        </a>



        <!-- MANAGE BOOKS -->

        <a
            href="books.php"
            class="menu-btn"
        >

            ✏️ Manage Books

        </a>



        <!-- ADD STUDENT -->

        <a
            href="add_student.php"
            class="menu-btn"
        >

            👨‍🎓 Add Student

        </a>



        <!-- VIEW STUDENTS -->

        <a
            href="view_students.php"
            class="menu-btn"
        >

            👥 View Students

        </a>



        <!-- ISSUE BOOK -->

        <a
            href="issue_book.php"
            class="menu-btn"
        >

            📖 Issue Book

        </a>



        <!-- RETURN BOOK -->

        <a
            href="return_book.php"
            class="menu-btn"
        >

            🔄 Return Book

        </a>



        <!-- ISSUED BOOKS -->

        <a
            href="view_issued_books.php"
            class="menu-btn"
        >

            📋 Issued Books

        </a>



        <!-- SEARCH BOOKS -->

        <a
            href="search_books.php"
            class="menu-btn"
        >

            🔍 Search Books

        </a>



        <!-- GENERATE REPORT -->

        <a
            href="generate_report.php"
            class="menu-btn"
        >

            📄 Generate Report

        </a>



        <!-- =================================
             HISTORY BUTTON
        ================================== -->

        <a
            href="history.php"
            class="menu-btn"
        >

            📜 History

        </a>


    </div>


</div>


</body>

</html>