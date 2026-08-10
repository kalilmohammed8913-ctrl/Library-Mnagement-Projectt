<?php

session_start();
include("db.php");


// ADMIN LOGIN CHECK

if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit();
}


$message = "";


// PAYMENT VERIFIED MESSAGE

if (isset($_GET['verified'])) {

    $message = "Payment verified successfully!";
}


// HISTORY DATA

$sql = "
    SELECT
        i.id,
        s.student_name,
        s.register_no,
        b.book_name,
        b.author_name,
        i.issue_date,
        i.due_date,
        i.return_date,
        i.fine,
        i.status,
        i.payment_status,
        i.payment_date,
        i.payment_method,
        i.returned_by,
        i.return_type

    FROM issue_books i

    LEFT JOIN students s
        ON i.student_id = s.id

    LEFT JOIN books b
        ON i.book_id = b.id

    ORDER BY i.id DESC
";


$result = mysqli_query($conn, $sql);


if (!$result) {

    die("Database Error: " . mysqli_error($conn));

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Library History</title>


<style>

/* =========================
   GENERAL
========================= */

* {

    box-sizing: border-box;

}


body {

    margin: 0;

    font-family: Arial, sans-serif;

    background: #f1f5f9;

    color: #1e293b;

}


/* =========================
   HEADER
========================= */

.header {

    background: #1e3a8a;

    color: white;

    padding: 20px 30px;

    display: flex;

    justify-content: space-between;

    align-items: center;

}


.header h2 {

    margin: 0;

}


/* =========================
   LOGOUT
========================= */

.logout {

    background: #ef4444;

    color: white;

    text-decoration: none;

    padding: 10px 18px;

    border-radius: 8px;

}


.logout:hover {

    background: #dc2626;

}


/* =========================
   CONTAINER
========================= */

.container {

    padding: 30px;

}


/* =========================
   BACK BUTTON
========================= */

.back-btn {

    display: inline-block;

    background: #475569;

    color: white;

    text-decoration: none;

    padding: 10px 18px;

    border-radius: 8px;

    margin-bottom: 20px;

}


.back-btn:hover {

    background: #334155;

}


/* =========================
   TITLE
========================= */

h1 {

    margin-bottom: 20px;

}


/* =========================
   SUCCESS MESSAGE
========================= */

.success-message {

    background: #dcfce7;

    color: #166534;

    padding: 15px;

    border-radius: 8px;

    margin-bottom: 20px;

    font-weight: bold;

}


/* =========================
   TABLE BOX
========================= */

.table-box {

    background: white;

    padding: 20px;

    border-radius: 12px;

    box-shadow:
        0 4px 15px rgba(0,0,0,0.08);

    overflow-x: auto;

}


/* =========================
   TABLE
========================= */

table {

    width: 100%;

    border-collapse: collapse;

    min-width: 1500px;

}


th {

    background: #1e3a8a;

    color: white;

    padding: 13px;

    text-align: left;

}


td {

    padding: 12px;

    border-bottom:
        1px solid #e2e8f0;

}


tr:hover {

    background: #f8fafc;

}


/* =========================
   STATUS
========================= */

.paid {

    color: #16a34a;

    font-weight: bold;

}


.pending {

    color: #dc2626;

    font-weight: bold;

}


.fine {

    color: #dc2626;

    font-weight: bold;

}


.no-fine {

    color: #16a34a;

}


.issued {

    color: #2563eb;

    font-weight: bold;

}


.returned {

    color: #16a34a;

    font-weight: bold;

}


.verified {

    color: #16a34a;

    font-weight: bold;

}


/* =========================
   VERIFY BUTTON
========================= */

.verify-btn {

    background: #16a34a;

    color: white;

    border: none;

    padding: 9px 13px;

    border-radius: 7px;

    cursor: pointer;

    font-weight: bold;

}


.verify-btn:hover {

    background: #15803d;

}


/* =========================
   DELETE BUTTON
========================= */

.delete-btn {

    background: #dc2626;

    color: white;

    border: none;

    padding: 9px 13px;

    border-radius: 7px;

    cursor: pointer;

    font-weight: bold;

    margin-top: 8px;

}


.delete-btn:hover {

    background: #b91c1c;

}


/* =========================
   MOBILE
========================= */

@media(max-width: 700px) {

    .header {

        padding: 15px;

    }


    .header h2 {

        font-size: 18px;

    }


    .container {

        padding: 15px;

    }


    h1 {

        font-size: 25px;

    }

}

</style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<div class="header">

    <h2>
        📚 Library Management System
    </h2>


    <a
        href="logout.php"
        class="logout"
    >
        Logout
    </a>

</div>



<!-- =========================
     MAIN CONTAINER
========================= -->

<div class="container">


    <!-- BACK -->

    <a
        href="dashboard.php"
        class="back-btn"
    >
        ← Back to Dashboard
    </a>


    <!-- TITLE -->

    <h1>
        📜 Library History
    </h1>


    <!-- SUCCESS MESSAGE -->

    <?php if ($message != "") { ?>

        <div class="success-message">

            ✅

            <?php

            echo htmlspecialchars($message);

            ?>

        </div>

    <?php } ?>



    <!-- TABLE -->

    <div class="table-box">

        <table>


            <tr>

                <th>#</th>

                <th>Student</th>

                <th>Register No</th>

                <th>Book</th>

                <th>Author</th>

                <th>Issue Date</th>

                <th>Due Date</th>

                <th>Return Date</th>

                <th>Fine</th>

                <th>Status</th>

                <th>Payment</th>

                <th>Method</th>

                <th>Payment Date</th>

                <th>Returned By</th>

                <th>Action</th>

            </tr>



            <?php

            $number = 1;


            if (mysqli_num_rows($result) > 0) {


                while ($row = mysqli_fetch_assoc($result)) {


                    $fine = (float)($row['fine'] ?? 0);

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

                    <?php

                    echo htmlspecialchars(
                        $row['student_name'] ?? '-'
                    );

                    ?>

                </td>



                <!-- REGISTER NUMBER -->

                <td>

                    <?php

                    echo htmlspecialchars(
                        $row['register_no'] ?? '-'
                    );

                    ?>

                </td>



                <!-- BOOK -->

                <td>

                    📚

                    <?php

                    echo htmlspecialchars(
                        $row['book_name'] ?? '-'
                    );

                    ?>

                </td>



                <!-- AUTHOR -->

                <td>

                    <?php

                    echo htmlspecialchars(
                        $row['author_name'] ?? '-'
                    );

                    ?>

                </td>



                <!-- ISSUE DATE -->

                <td>

                    <?php

                    if (!empty($row['issue_date'])) {

                        echo date(
                            "d-m-Y",
                            strtotime($row['issue_date'])
                        );

                    } else {

                        echo "-";

                    }

                    ?>

                </td>



                <!-- DUE DATE -->

                <td>

                    <?php

                    if (!empty($row['due_date'])) {

                        echo date(
                            "d-m-Y",
                            strtotime($row['due_date'])
                        );

                    } else {

                        echo "-";

                    }

                    ?>

                </td>



                <!-- RETURN DATE -->

                <td>

                    <?php

                    if (!empty($row['return_date'])) {

                        echo date(
                            "d-m-Y",
                            strtotime($row['return_date'])
                        );

                    } else {

                        echo "-";

                    }

                    ?>

                </td>



                <!-- FINE -->

                <td>

                    <?php

                    if ($fine > 0) {

                        echo
                            "<span class='fine'>₹"
                            .
                            number_format(
                                $fine,
                                2
                            )
                            .
                            "</span>";

                    } else {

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

                    if (
                        strtolower(
                            $row['status'] ?? ''
                        ) == 'returned'
                    ) {

                        echo
                            "<span class='returned'>
                                ✅ Returned
                            </span>";

                    } else {

                        echo
                            "<span class='issued'>
                                📖 Issued
                            </span>";

                    }

                    ?>

                </td>



                <!-- PAYMENT -->

                <td>

                    <?php

                    if (
                        strtolower(
                            $row['payment_status'] ?? ''
                        ) == 'paid'
                    ) {

                        echo
                            "<span class='paid'>
                                ✅ Success
                            </span>";

                    } else {

                        echo
                            "<span class='pending'>
                                ⏳ Pending Verification
                            </span>";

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

                    } else {

                        echo "-";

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

                    } else {

                        echo "-";

                    }

                    ?>

                </td>



                <!-- RETURNED BY -->

                <td>

                    <?php

                    echo !empty(
                        $row['returned_by']
                    )

                    ?

                    htmlspecialchars(
                        $row['returned_by']
                    )

                    :

                    "-";

                    ?>

                </td>



                <!-- ACTION -->

                <td>


                    <!-- VERIFY PAYMENT -->

                    <?php

                    if (
                        strtolower(
                            $row['payment_status'] ?? ''
                        ) == 'paid'
                    ) {

                    ?>

                        <span class="verified">

                            ✅ Verified

                        </span>

                    <?php

                    } else {

                    ?>


                        <form
                            method="POST"
                            action="verify_payment.php"

                            onsubmit="
                                return confirm(
                                    'Are you sure you want to verify this payment?'
                                );
                            "
                        >


                            <input
                                type="hidden"
                                name="issue_id"
                                value="<?php
                                    echo $row['id'];
                                ?>"
                            >


                            <button
                                type="submit"
                                name="verify_payment"
                                class="verify-btn"
                            >

                                ✅ Verify Payment

                            </button>


                        </form>


                    <?php

                    }

                    ?>


                    <!-- DELETE HISTORY -->

                    <form
                        method="POST"
                        action="delete_history.php"

                        onsubmit="
                            return confirm(
                                'Are you sure you want to delete this history?'
                            );
                        "
                    >


                        <input
                            type="hidden"
                            name="issue_id"
                            value="<?php
                                echo $row['id'];
                            ?>"
                        >


                        <button
                            type="submit"
                            name="delete_history"
                            class="delete-btn"
                        >

                            🗑 Delete History

                        </button>


                    </form>


                </td>


            </tr>


            <?php

                }

            ?>


            <!-- NO HISTORY -->

            <?php

            } else {

            ?>


            <tr>

                <td
                    colspan="15"
                    style="
                        text-align:center;
                        padding:30px;
                    "
                >

                    📭 No history found.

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