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
   GET ALL HISTORY
========================================= */

$sql = "
    SELECT
        ib.id,

        s.student_name,
        s.register_no,
        s.department,

        b.book_name,
        b.author_name,

        ib.issue_date,
        ib.due_date,
        ib.return_date,

        ib.fine,
        ib.status,

        ib.payment_status,
        ib.payment_date,
        ib.payment_method,
        ib.payment_proof,

        ib.returned_by,
        ib.return_type

    FROM issue_books ib

    LEFT JOIN students s
        ON ib.student_id = s.id

    LEFT JOIN books b
        ON ib.book_id = b.id

    ORDER BY ib.id DESC
";


$result = mysqli_query($conn, $sql);


if (!$result) {

    die(
        "Database Error: "
        . mysqli_error($conn)
    );

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
    Admin History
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

    width: 100%;

    background:

        linear-gradient(
            135deg,
            #1e3a8a,
            #2563eb
        );

    color: white;

    padding: 18px 30px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow:

        0 4px 15px
        rgba(0,0,0,0.15);

}


.header h2 {

    font-size: 23px;

}


.logout {

    text-decoration: none;

    background: white;

    color: #1e3a8a;

    padding: 9px 16px;

    border-radius: 8px;

    font-weight: bold;

}


/* =========================================
   MAIN
========================================= */

.container {

    width: 95%;

    max-width: 1500px;

    margin: 30px auto;

}


/* =========================================
   TITLE
========================================= */

.page-title {

    background: white;

    padding: 25px;

    border-radius: 15px;

    margin-bottom: 20px;

    box-shadow:

        0 5px 20px
        rgba(0,0,0,0.08);

}


.page-title h1 {

    font-size: 28px;

    color: #1e3a8a;

    margin-bottom: 7px;

}


.page-title p {

    color: #64748b;

}


/* =========================================
   SUMMARY CARDS
========================================= */

.summary {

    display: grid;

    grid-template-columns:

        repeat(
            4,
            1fr
        );

    gap: 18px;

    margin-bottom: 25px;

}


.summary-card {

    background: white;

    padding: 20px;

    border-radius: 14px;

    box-shadow:

        0 5px 20px
        rgba(0,0,0,0.07);

}


.summary-card h4 {

    color: #64748b;

    margin-bottom: 8px;

}


.summary-card h2 {

    font-size: 28px;

    color: #1e3a8a;

}


/* =========================================
   TABLE BOX
========================================= */

.table-box {

    background: white;

    padding: 20px;

    border-radius: 15px;

    box-shadow:

        0 5px 20px
        rgba(0,0,0,0.08);

    overflow-x: auto;

}


/* =========================================
   TABLE
========================================= */

table {

    width: 100%;

    border-collapse: collapse;

    min-width: 1450px;

}


th {

    background:

        linear-gradient(
            135deg,
            #1e3a8a,
            #2563eb
        );

    color: white;

    padding: 13px;

    text-align: left;

    font-size: 14px;

    white-space: nowrap;

}


td {

    padding: 12px;

    border-bottom:

        1px solid #e2e8f0;

    font-size: 14px;

    white-space: nowrap;

}


tr:hover {

    background: #f8fafc;

}


/* =========================================
   STATUS
========================================= */

.issued {

    background: #dbeafe;

    color: #1d4ed8;

    padding: 6px 10px;

    border-radius: 20px;

    font-weight: bold;

}


.returned {

    background: #dcfce7;

    color: #15803d;

    padding: 6px 10px;

    border-radius: 20px;

    font-weight: bold;

}


/* =========================================
   PAYMENT
========================================= */

.paid {

    background: #dcfce7;

    color: #15803d;

    padding: 6px 10px;

    border-radius: 20px;

    font-weight: bold;

}


.pending {

    background: #fef3c7;

    color: #b45309;

    padding: 6px 10px;

    border-radius: 20px;

    font-weight: bold;

}


/* =========================================
   FINE
========================================= */

.fine {

    color: #dc2626;

    font-weight: bold;

}


.no-fine {

    color: #16a34a;

    font-weight: bold;

}


/* =========================================
   PROOF BUTTON
========================================= */

.proof-btn {

    display: inline-block;

    background: #2563eb;

    color: white;

    text-decoration: none;

    padding: 6px 11px;

    border-radius: 7px;

    font-size: 13px;

    font-weight: bold;

}


.proof-btn:hover {

    background: #1d4ed8;

}


.no-proof {

    color: #94a3b8;

}


/* =========================================
   EMPTY
========================================= */

.empty {

    text-align: center;

    padding: 40px;

    color: #64748b;

    font-size: 16px;

}


/* =========================================
   RESPONSIVE
========================================= */

@media
(max-width: 900px) {

    .summary {

        grid-template-columns:

            repeat(
                2,
                1fr
            );

    }

}


@media
(max-width: 550px) {

    .header {

        padding: 15px;

    }


    .header h2 {

        font-size: 17px;

    }


    .container {

        width: 96%;

    }


    .summary {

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

        📚 Library Management System

    </h2>


    <a
        href="dashboard.php"
        class="logout"
    >

        ← Dashboard

    </a>


</div>



<!-- =========================================
     MAIN CONTAINER
========================================= -->

<div class="container">



    <!-- =====================================
         TITLE
    ====================================== -->

    <div class="page-title">

        <h1>

            📜 Library History

        </h1>


        <p>

            View all student book issue,
            return and payment activities.

        </p>

    </div>



<?php


/* =========================================
   SUMMARY CALCULATIONS
========================================= */


$total_records = 0;

$total_returned = 0;

$total_issued = 0;

$total_paid = 0;


$count_sql = "

    SELECT

        COUNT(*) AS total,

        SUM(
            CASE
                WHEN status = 'Returned'
                THEN 1
                ELSE 0
            END
        ) AS returned_count,

        SUM(
            CASE
                WHEN status = 'Issued'
                THEN 1
                ELSE 0
            END
        ) AS issued_count,

        SUM(
            CASE
                WHEN payment_status = 'Paid'
                THEN 1
                ELSE 0
            END
        ) AS paid_count

    FROM issue_books

";


$count_result = mysqli_query(
    $conn,
    $count_sql
);


if ($count_result) {

    $count_data =
        mysqli_fetch_assoc(
            $count_result
        );


    $total_records =
        $count_data['total'] ?? 0;


    $total_returned =
        $count_data['returned_count'] ?? 0;


    $total_issued =
        $count_data['issued_count'] ?? 0;


    $total_paid =
        $count_data['paid_count'] ?? 0;

}

?>



<!-- =========================================
     SUMMARY
========================================= -->

<div class="summary">


    <div class="summary-card">

        <h4>
            📚 Total Records
        </h4>

        <h2>

            <?php
            echo $total_records;
            ?>

        </h2>

    </div>



    <div class="summary-card">

        <h4>
            📖 Currently Issued
        </h4>

        <h2>

            <?php
            echo $total_issued;
            ?>

        </h2>

    </div>



    <div class="summary-card">

        <h4>
            🔄 Books Returned
        </h4>

        <h2>

            <?php
            echo $total_returned;
            ?>

        </h2>

    </div>



    <div class="summary-card">

        <h4>
            💳 Paid Transactions
        </h4>

        <h2>

            <?php
            echo $total_paid;
            ?>

        </h2>

    </div>


</div>



<!-- =========================================
     HISTORY TABLE
========================================= -->

<div class="table-box">


<table>


<tr>

    <th>
        #
    </th>

    <th>
        Student
    </th>

    <th>
        Register No
    </th>

    <th>
        Department
    </th>

    <th>
        Book
    </th>

    <th>
        Author
    </th>

    <th>
        Issue Date
    </th>

    <th>
        Due Date
    </th>

    <th>
        Return Date
    </th>

    <th>
        Fine
    </th>

    <th>
        Status
    </th>

    <th>
        Payment
    </th>

    <th>
        Payment Date
    </th>

    <th>
        Method
    </th>

    <th>
        Proof
    </th>

    <th>
        Returned By
    </th>

    <th>
        Return Type
    </th>

</tr>



<?php


$number = 1;


if (
    mysqli_num_rows(
        $result
    ) == 0
) {

?>


<tr>

    <td
        colspan="17"
        class="empty"
    >

        📭 No library history available.

    </td>

</tr>


<?php

}


while (
    $row =
    mysqli_fetch_assoc(
        $result
    )
) {


?>


<tr>


<!-- NUMBER -->

<td>

    <?php
    echo $number++;
    ?>

</td>



<!-- STUDENT -->

<td>

    👨‍🎓

    <strong>

        <?php

        echo htmlspecialchars(

            $row['student_name']
            ?? '-'

        );

        ?>

    </strong>

</td>



<!-- REGISTER -->

<td>

    <?php

    echo htmlspecialchars(

        $row['register_no']
        ?? '-'

    );

    ?>

</td>



<!-- DEPARTMENT -->

<td>

    <?php

    echo htmlspecialchars(

        $row['department']
        ?? '-'

    );

    ?>

</td>



<!-- BOOK -->

<td>

    📚

    <?php

    echo htmlspecialchars(

        $row['book_name']
        ?? '-'

    );

    ?>

</td>



<!-- AUTHOR -->

<td>

    <?php

    echo htmlspecialchars(

        $row['author_name']
        ?? '-'

    );

    ?>

</td>



<!-- ISSUE DATE -->

<td>

    <?php

    if (
        !empty(
            $row['issue_date']
        )
    ) {

        echo date(

            "d-m-Y",

            strtotime(
                $row['issue_date']
            )

        );

    }
    else {

        echo "-";

    }

    ?>

</td>



<!-- DUE DATE -->

<td>

    <?php

    if (
        !empty(
            $row['due_date']
        )
    ) {

        echo date(

            "d-m-Y",

            strtotime(
                $row['due_date']
            )

        );

    }
    else {

        echo "-";

    }

    ?>

</td>



<!-- RETURN DATE -->

<td>

    <?php

    if (
        !empty(
            $row['return_date']
        )
    ) {

        echo date(

            "d-m-Y",

            strtotime(
                $row['return_date']
            )

        );

    }
    else {

        echo "-";

    }

    ?>

</td>



<!-- FINE -->

<td>

<?php


$fine = (float)
    (
        $row['fine']
        ?? 0
    );


if (
    $fine > 0
) {

    echo

        "<span class='fine'>

            ₹"
        .
        number_format(
            $fine,
            2
        )
        .

        "</span>";

}
else {

    echo

        "<span class='no-fine'>

            No Fine

        </span>";

}

?>

</td>



<!-- STATUS -->

<td>

<?php


$status =
    strtolower(

        trim(

            $row['status']
            ?? 'Issued'

        )

    );


if (
    $status ==
    'returned'
) {

?>

    <span class="returned">

        🔄 Returned

    </span>

<?php

}
else {

?>

    <span class="issued">

        📖 Issued

    </span>

<?php

}

?>

</td>



<!-- PAYMENT STATUS -->

<td>

<?php


$payment =
    strtolower(

        trim(

            $row['payment_status']
            ?? 'Pending'

        )

    );


if (
    $payment ==
    'paid'
) {

?>

    <span class="paid">

        ✅ Paid

    </span>

<?php

}
else {

?>

    <span class="pending">

        ⏳ Pending

    </span>

<?php

}

?>

</td>



<!-- PAYMENT DATE -->

<td>

<?php

if (
    !empty(
        $row['payment_date']
    )
) {

    echo date(

        "d-m-Y",

        strtotime(
            $row['payment_date']
        )

    );

}
else {

    echo "-";

}

?>

</td>



<!-- PAYMENT METHOD -->

<td>

<?php

if (
    !empty(
        $row['payment_method']
    )
) {

    echo htmlspecialchars(

        $row['payment_method']

    );

}
else {

    echo "-";

}

?>

</td>



<!-- PAYMENT PROOF -->

<td>

<?php


if (
    !empty(
        $row['payment_proof']
    )
) {

?>

    <a
        href="<?php

        echo htmlspecialchars(

            $row['payment_proof']

        );

        ?>"
        target="_blank"
        class="proof-btn"
    >

        👁 View Proof

    </a>

<?php

}
else {

?>

    <span class="no-proof">

        No Proof

    </span>

<?php

}

?>

</td>



<!-- RETURNED BY -->

<td>

<?php

if (
    !empty(
        $row['returned_by']
    )
) {

    echo htmlspecialchars(

        $row['returned_by']

    );

}
else {

    echo "-";

}

?>

</td>



<!-- RETURN TYPE -->

<td>

<?php

if (
    !empty(
        $row['return_type']
    )
) {

    echo htmlspecialchars(

        $row['return_type']

    );

}
else {

    echo "-";

}

?>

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