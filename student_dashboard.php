<?php

session_start();
include("db.php");

/* =========================================================
   STUDENT LOGIN CHECK
   ========================================================= */

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = (int)$_SESSION['student_id'];


/* =========================================================
   GET STUDENT DETAILS
   ========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM students WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found.");
}

$student_name = $student['student_name'];

$message = "";
$error = "";


/* =========================================================
   RETURN BOOK / PAYMENT SUBMISSION
   ========================================================= */

if (isset($_POST['return_book'])) {

    $issue_id = (int)$_POST['issue_id'];

    /* -----------------------------------------------------
       GET ISSUE DETAILS
       ----------------------------------------------------- */

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM issue_books
         WHERE id = ?
         AND student_id = ?
         AND status = 'Issued'"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $issue_id,
        $student_id
    );

    mysqli_stmt_execute($stmt);

    $issue_result = mysqli_stmt_get_result($stmt);

    $issue = mysqli_fetch_assoc($issue_result);

    if (!$issue) {

        $error = "Invalid book return request.";

    } else {

        $today = date("Y-m-d");

        $due_date = $issue['due_date'];

        /* -------------------------------------------------
           CALCULATE FINE
           ------------------------------------------------- */

        $fine = 0;

        if ($today > $due_date) {

            $date1 = new DateTime($due_date);
            $date2 = new DateTime($today);

            $days_late = $date1->diff($date2)->days;

            $fine = $days_late * 5;
        }


        /* =================================================
           IF FINE EXISTS
           ================================================= */

        if ($fine > 0) {

            /* ---------------------------------------------
               PAYMENT SCREENSHOT REQUIRED
               --------------------------------------------- */

            if (
                !isset($_FILES['payment_proof']) ||
                $_FILES['payment_proof']['error'] != 0
            ) {

                $error =
                    "Please upload your GPay payment screenshot.";

            } else {

                $file = $_FILES['payment_proof'];

                $allowed_types = [
                    "image/jpeg",
                    "image/jpg",
                    "image/png",
                    "image/webp"
                ];

                if (!in_array($file['type'], $allowed_types)) {

                    $error =
                        "Only JPG, JPEG, PNG or WEBP images are allowed.";

                } elseif ($file['size'] > 5 * 1024 * 1024) {

                    $error =
                        "Image size must be less than 5 MB.";

                } else {

                    /* -------------------------------------
                       CREATE UPLOAD DIRECTORY
                       ------------------------------------- */

                    $upload_dir =
                        "uploads/payment_proofs/";

                    if (!is_dir($upload_dir)) {
                        mkdir(
                            $upload_dir,
                            0777,
                            true
                        );
                    }


                    /* -------------------------------------
                       CREATE UNIQUE FILE NAME
                       ------------------------------------- */

                    $extension =
                        strtolower(
                            pathinfo(
                                $file['name'],
                                PATHINFO_EXTENSION
                            )
                        );

                    $new_file_name =
                        "payment_" .
                        $student_id .
                        "_" .
                        $issue_id .
                        "_" .
                        time() .
                        "." .
                        $extension;

                    $file_path =
                        $upload_dir .
                        $new_file_name;


                    /* -------------------------------------
                       MOVE FILE
                       ------------------------------------- */

                    if (
                        move_uploaded_file(
                            $file['tmp_name'],
                            $file_path
                        )
                    ) {

                        /* ---------------------------------
                           UPDATE ISSUE BOOK
                           --------------------------------- */

                        $update = mysqli_prepare(
                            $conn,
                            "UPDATE issue_books
                             SET
                                return_date = CURDATE(),
                                fine = ?,
                                status = 'Returned',
                                payment_status = 'Pending Verification',
                                payment_date = CURDATE(),
                                payment_proof = ?,
                                payment_method = 'GPay',
                                returned_by = ?,
                                return_type = 'GPay'
                             WHERE id = ?
                             AND student_id = ?"
                        );

                        $returned_by = $student_name;

                        mysqli_stmt_bind_param(
                            $update,
                            "issii",
                            $fine,
                            $file_path,
                            $returned_by,
                            $issue_id,
                            $student_id
                        );

                        if (
                            mysqli_stmt_execute($update)
                        ) {

                            /* -----------------------------
                               INCREASE BOOK AVAILABLE COUNT
                               ----------------------------- */

                            $book_id =
                                (int)$issue['book_id'];

                            mysqli_query(
                                $conn,
                                "UPDATE books
                                 SET available = available + 1
                                 WHERE id = $book_id"
                            );


                            $message =
                                "Payment screenshot submitted successfully. Return is pending verification.";

                        } else {

                            $error =
                                "Database update failed.";
                        }

                    } else {

                        $error =
                            "Failed to upload payment screenshot.";
                    }
                }
            }

        }

        /* =================================================
           NO FINE
           ================================================= */

        else {

            $update = mysqli_prepare(
                $conn,
                "UPDATE issue_books
                 SET
                    return_date = CURDATE(),
                    fine = 0,
                    status = 'Returned',
                    payment_status = 'No Fine',
                    payment_method = NULL,
                    returned_by = ?,
                    return_type = 'Normal'
                 WHERE id = ?
                 AND student_id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "sii",
                $student_name,
                $issue_id,
                $student_id
            );

            if (
                mysqli_stmt_execute($update)
            ) {

                $book_id =
                    (int)$issue['book_id'];

                mysqli_query(
                    $conn,
                    "UPDATE books
                     SET available = available + 1
                     WHERE id = $book_id"
                );

                $message =
                    "Book returned successfully.";

            } else {

                $error =
                    "Book return failed.";
            }
        }
    }
}


/* =========================================================
   CURRENTLY ISSUED BOOKS
   ========================================================= */

$issued_books = [];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        i.id,
        i.book_id,
        i.issue_date,
        i.due_date,
        i.fine,
        b.book_name,
        b.author_name
     FROM issue_books i
     INNER JOIN books b
        ON i.book_id = b.id
     WHERE i.student_id = ?
     AND i.status = 'Issued'
     ORDER BY i.id DESC"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);

mysqli_stmt_execute($stmt);

$issued_result =
    mysqli_stmt_get_result($stmt);

while (
    $row = mysqli_fetch_assoc(
        $issued_result
    )
) {

    $issued_books[] = $row;
}


/* =========================================================
   RETURN HISTORY
   ========================================================= */

$history = [];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        i.*,
        b.book_name
     FROM issue_books i
     INNER JOIN books b
        ON i.book_id = b.id
     WHERE i.student_id = ?
     AND i.status = 'Returned'
     ORDER BY i.id DESC"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);

mysqli_stmt_execute($stmt);

$history_result =
    mysqli_stmt_get_result($stmt);

while (
    $row = mysqli_fetch_assoc(
        $history_result
    )
) {

    $history[] = $row;
}


/* =========================================================
   STATISTICS
   ========================================================= */

$total_issued = count($issued_books);

$total_returned = count($history);


/* =========================================================
   TOTAL FINE PAID
   ========================================================= */

$total_fine_paid = 0;

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        COALESCE(SUM(fine),0) AS total_fine
     FROM issue_books
     WHERE student_id = ?
     AND status = 'Returned'
     AND payment_status = 'Paid'"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);

mysqli_stmt_execute($stmt);

$fine_result =
    mysqli_stmt_get_result($stmt);

$fine_row =
    mysqli_fetch_assoc(
        $fine_result
    );

$total_fine_paid =
    $fine_row['total_fine'] ?? 0;

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Student Dashboard</title>


<style>

/* =====================================================
   GENERAL
   ===================================================== */

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    background: #eef3f8;

    color: #172b4d;
}


/* =====================================================
   HEADER
   ===================================================== */

.header {

    background:
        linear-gradient(
            135deg,
            #173f9f,
            #2858c7
        );

    color: white;

    padding: 20px 5%;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow:
        0 4px 15px
        rgba(0,0,0,0.15);
}

.header h2 {

    margin: 0;

    font-size: 24px;
}

.logout {

    background: white;

    color: #1f4bb5;

    padding: 10px 18px;

    border-radius: 8px;

    text-decoration: none;

    font-weight: bold;
}

.logout:hover {

    background: #e8eefc;
}


/* =====================================================
   MAIN
   ===================================================== */

.container {

    width: 90%;

    max-width: 1400px;

    margin: 35px auto;
}

.welcome {

    margin-bottom: 25px;
}

.welcome h1 {

    color: #123d91;

    margin-bottom: 5px;
}

.welcome p {

    color: #64748b;

    font-size: 17px;
}


/* =====================================================
   STUDENT INFO
   ===================================================== */

.info-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 20px;

    margin-bottom: 25px;
}

.info-card {

    background: white;

    padding: 20px;

    border-radius: 15px;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);
}

.info-card h4 {

    margin: 0 0 10px;

    color: #56708f;
}

.info-card p {

    margin: 0;

    font-size: 18px;

    font-weight: bold;

    color: #1746a2;
}


/* =====================================================
   STATISTICS
   ===================================================== */

.stats {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 20px;

    margin-bottom: 40px;
}

.stat-card {

    background: white;

    border-radius: 15px;

    padding: 28px;

    text-align: center;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);
}

.stat-card h4 {

    color: #56708f;

    margin: 0 0 15px;

    font-size: 17px;
}

.stat-card h2 {

    margin: 0;

    color: #2862dd;

    font-size: 34px;
}


/* =====================================================
   SECTION TITLE
   ===================================================== */

.section-title {

    color: #143f94;

    margin-top: 35px;

    margin-bottom: 15px;
}


/* =====================================================
   TABLE
   ===================================================== */

.table-box {

    background: white;

    border-radius: 16px;

    overflow-x: auto;

    box-shadow:
        0 5px 18px
        rgba(0,0,0,0.08);

    margin-bottom: 40px;
}

table {

    width: 100%;

    border-collapse: collapse;

    min-width: 900px;
}

th {

    background: #2447b5;

    color: white;

    padding: 16px;

    text-align: center;

    font-size: 16px;
}

td {

    padding: 16px;

    text-align: center;

    border-bottom:
        1px solid #e3e8ef;

    font-size: 15px;
}

tr:last-child td {

    border-bottom: none;
}


/* =====================================================
   FINE
   ===================================================== */

.fine {

    color: #e32929;

    font-weight: bold;
}

.no-fine {

    color: #08a448;

    font-weight: bold;
}

.paid {

    color: #08a448;

    font-weight: bold;
}


/* =====================================================
   BUTTONS
   ===================================================== */

.gpay-btn {

    background: #2864df;

    color: white;

    border: none;

    padding: 12px 18px;

    border-radius: 9px;

    cursor: pointer;

    font-size: 15px;

    font-weight: bold;
}

.gpay-btn:hover {

    background: #174dbd;
}


.return-btn {

    background: #0ba34a;

    color: white;

    border: none;

    padding: 12px 18px;

    border-radius: 9px;

    cursor: pointer;

    font-weight: bold;
}


/* =====================================================
   PAYMENT BOX
   ===================================================== */

.payment-box {

    margin-top: 15px;

    background: #f1f7ff;

    border: 2px solid #2764e8;

    border-radius: 15px;

    padding: 25px;

    width: 100%;

    max-width: 460px;

    margin-left: auto;

    margin-right: auto;
}

.payment-box h3 {

    margin-top: 0;

    color: #172b4d;

    font-size: 21px;
}


/* =====================================================
   QR IMAGE
   ===================================================== */

.qr-image {

    display: block;

    width: 260px;

    height: 260px;

    object-fit: contain;

    margin: 20px auto;

    background: white;

    border-radius: 10px;

    padding: 8px;

    border: 1px solid #ddd;
}


/* =====================================================
   PAYMENT PROOF
   ===================================================== */

.upload-box {

    background: white;

    border-radius: 10px;

    padding: 15px;

    margin-top: 15px;

    border: 1px solid #d7e0ec;
}

.upload-box label {

    display: block;

    font-weight: bold;

    margin-bottom: 10px;

    color: #24416d;
}

.upload-box input[type="file"] {

    width: 100%;

    padding: 10px;

    border: 1px solid #ccd6e4;

    border-radius: 7px;

    background: #f8fafc;

    cursor: pointer;
}


/* =====================================================
   PREVIEW
   ===================================================== */

.preview {

    display: none;

    width: 180px;

    max-height: 180px;

    object-fit: contain;

    margin: 15px auto;

    border-radius: 10px;

    border: 2px solid #21a35a;
}


/* =====================================================
   SUBMIT BUTTON
   ===================================================== */

.confirm-btn {

    width: 100%;

    margin-top: 15px;

    padding: 13px;

    border: none;

    border-radius: 8px;

    background: #0ca64b;

    color: white;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;
}

.confirm-btn:disabled {

    background: #aab4c2;

    cursor: not-allowed;

    opacity: 0.8;
}


/* =====================================================
   ALERT
   ===================================================== */

.success {

    background: #dcfce7;

    color: #166534;

    border-left:
        5px solid #16a34a;

    padding: 15px;

    margin-bottom: 20px;

    border-radius: 8px;
}

.error {

    background: #fee2e2;

    color: #991b1b;

    border-left:
        5px solid #dc2626;

    padding: 15px;

    margin-bottom: 20px;

    border-radius: 8px;
}


/* =====================================================
   DUE DATE PASSED
   ===================================================== */

.overdue {

    color: #e32929;

    font-weight: bold;

    display: block;

    margin-top: 5px;
}


/* =====================================================
   MOBILE
   ===================================================== */

@media(max-width: 800px) {

    .info-grid,
    .stats {

        grid-template-columns: 1fr;
    }

    .header {

        flex-direction: column;

        gap: 15px;

        text-align: center;
    }

    .container {

        width: 95%;
    }
}

</style>

</head>


<body>


<!-- =====================================================
     HEADER
     ===================================================== -->

<div class="header">

    <h2>
        📚 Library Management System
    </h2>

    <a
        href="student_logout.php"
        class="logout"
    >
        Logout
    </a>

</div>


<!-- =====================================================
     MAIN CONTAINER
     ===================================================== -->

<div class="container">


<!-- =====================================================
     WELCOME
     ===================================================== -->

<div class="welcome">

    <h1>
        Student Dashboard
    </h1>

    <p>

        Welcome,
        <strong>
            <?php
            echo htmlspecialchars(
                $student_name
            );
            ?>
        </strong>

    </p>

</div>


<!-- =====================================================
     ALERT MESSAGE
     ===================================================== -->

<?php if ($message != "") { ?>

    <div class="success">

        ✅

        <?php
        echo htmlspecialchars(
            $message
        );
        ?>

    </div>

<?php } ?>


<?php if ($error != "") { ?>

    <div class="error">

        ❌

        <?php
        echo htmlspecialchars(
            $error
        );
        ?>

    </div>

<?php } ?>


<!-- =====================================================
     STUDENT INFORMATION
     ===================================================== -->

<div class="info-grid">


    <div class="info-card">

        <h4>
            👨‍🎓 Student Name
        </h4>

        <p>
            <?php
            echo htmlspecialchars(
                $student['student_name']
            );
            ?>
        </p>

    </div>


    <div class="info-card">

        <h4>
            🆔 Register Number
        </h4>

        <p>
            <?php
            echo htmlspecialchars(
                $student['register_no']
            );
            ?>
        </p>

    </div>


    <div class="info-card">

        <h4>
            🎓 Department
        </h4>

        <p>
            <?php
            echo htmlspecialchars(
                $student['department']
            );
            ?>
        </p>

    </div>


</div>


<!-- =====================================================
     STATISTICS
     ===================================================== -->

<div class="stats">


    <div class="stat-card">

        <h4>
            📖 Currently Issued
        </h4>

        <h2>
            <?php
            echo $total_issued;
            ?>
        </h2>

    </div>


    <div class="stat-card">

        <h4>
            🔄 Books Returned
        </h4>

        <h2>
            <?php
            echo $total_returned;
            ?>
        </h2>

    </div>


    <div class="stat-card">

        <h4>
            💰 Total Fine Paid
        </h4>

        <h2>

            ₹<?php

            echo number_format(
                $total_fine_paid,
                2
            );

            ?>

        </h2>

    </div>


</div>


<!-- =====================================================
     ISSUED BOOKS
     ===================================================== -->

<h2 class="section-title">

    📖 My Issued Books

</h2>


<div class="table-box">

<table>


<tr>

    <th>#</th>

    <th>Book</th>

    <th>Author</th>

    <th>Issue Date</th>

    <th>Due Date</th>

    <th>Fine</th>

    <th>Action</th>

</tr>


<?php

if (
    count($issued_books) == 0
) {

?>

<tr>

    <td
        colspan="7"
        style="
            text-align:center;
            padding:30px;
        "
    >

        📭 No books currently issued.

    </td>

</tr>

<?php

}

$number = 1;

foreach (
    $issued_books
    as $row
) {

    $today =
        date("Y-m-d");

    $due_date =
        $row['due_date'];

    $fine = 0;

    $is_overdue = false;


    /* -----------------------------------------------
       CHECK DUE DATE
       ----------------------------------------------- */

    if (
        $today > $due_date
    ) {

        $is_overdue = true;

        $date1 =
            new DateTime(
                $due_date
            );

        $date2 =
            new DateTime(
                $today
            );

        $days_late =
            $date1->diff(
                $date2
            )->days;

        $fine =
            $days_late * 5;
    }

?>

<tr>


<!-- NUMBER -->

<td>

    <?php
    echo $number++;
    ?>

</td>


<!-- BOOK -->

<td>

    📚

    <strong>

        <?php
        echo htmlspecialchars(
            $row['book_name']
        );
        ?>

    </strong>

</td>


<!-- AUTHOR -->

<td>

    <?php
    echo htmlspecialchars(
        $row['author_name']
    );
    ?>

</td>


<!-- ISSUE DATE -->

<td>

    <?php
    echo date(
        "d-m-Y",
        strtotime(
            $row['issue_date']
        )
    );
    ?>

</td>


<!-- DUE DATE -->

<td>

    <?php

    echo date(
        "d-m-Y",
        strtotime(
            $row['due_date']
        )
    );

    ?>

    <?php if ($is_overdue) { ?>

        <span class="overdue">

            ⚠️ Due Date Passed

        </span>

    <?php } ?>

</td>


<!-- FINE -->

<td>

<?php

if ($fine > 0) {

    echo
        "<span class='fine'>
        ₹" .
        number_format(
            $fine,
            2
        ) .
        "</span>";

} else {

    echo
        "<span class='no-fine'>
        No Fine
        </span>";
}

?>

</td>


<!-- ACTION -->

<td>


<?php if ($is_overdue && $fine > 0) { ?>


<!-- =================================================
     OVERDUE
     GPay PAYMENT REQUIRED
     ================================================= -->


<button
    type="button"
    class="gpay-btn"
    onclick="
        showGPay(
            <?php
            echo $row['id'];
            ?>
        )
    "
>

    💳 Pay Fine with GPay

</button>


<div
    class="payment-box"
    id="gpay_<?php
    echo $row['id'];
    ?>"
    style="display:none;"
>


    <h3>

        💳 GPay Payment

    </h3>


    <p>

        Your due date has passed.

    </p>


    <p>

        Fine Amount:

        <strong class="fine">

            ₹<?php
            echo number_format(
                $fine,
                2
            );
            ?>

        </strong>

    </p>


    <!-- =================================================
         QR CODE
         IMPORTANT:
         images/gpay_qr.png
         ================================================= -->

    <img
        src="images/gpay_qr.png"
        alt="GPay QR Code"
        class="qr-image"
        onerror="
            this.style.display='none';
            document.getElementById(
                'qr_error_<?php echo $row['id']; ?>'
            ).style.display='block';
        "
    >


    <div
        id="qr_error_<?php
        echo $row['id'];
        ?>"
        style="
            display:none;
            color:#dc2626;
            font-weight:bold;
            margin:15px;
        "
    >

        ❌ QR image not found.

        <br><br>

        Make sure this file exists:

        <br>

        <small>
            C:\xampp\htdocs\library-management\images\gpay_qr.png
        </small>

    </div>


    <p>

        📱 Scan this QR code using GPay

    </p>


    <!-- =================================================
         PAYMENT SCREENSHOT FORM
         ================================================= -->

    <form
        method="POST"
        enctype="multipart/form-data"
    >


        <input
            type="hidden"
            name="issue_id"
            value="<?php
            echo $row['id'];
            ?>"
        >


        <!-- =================================================
             SCREENSHOT UPLOAD
             ================================================= -->

        <div class="upload-box">

            <label>

                📸 Upload GPay Payment Screenshot

            </label>


            <input
                type="file"
                name="payment_proof"
                id="proof_<?php
                echo $row['id'];
                ?>"
                accept="
                    image/png,
                    image/jpeg,
                    image/jpg,
                    image/webp
                "
                onchange="
                    enableSubmit(
                        <?php
                        echo $row['id'];
                        ?>
                    )
                "
            >


            <!-- PREVIEW -->

            <img
                id="preview_<?php
                echo $row['id'];
                ?>"
                class="preview"
                alt="Payment Screenshot Preview"
            >

        </div>


        <!-- =================================================
             SUBMIT BUTTON
             INITIALLY DISABLED
             ================================================= -->

        <button
            type="submit"
            name="return_book"
            id="submit_<?php
            echo $row['id'];
            ?>"
            class="confirm-btn"
            disabled
        >

            🔒 Upload Screenshot First

        </button>


    </form>


</div>


<?php } else { ?>


<!-- =================================================
     NO FINE
     DIRECT RETURN
     ================================================= -->

<form method="POST">


    <input
        type="hidden"
        name="issue_id"
        value="<?php
        echo $row['id'];
        ?>"
    >


    <button
        type="submit"
        name="return_book"
        class="return-btn"
    >

        🔄 Return Book

    </button>


</form>


<?php } ?>


</td>


</tr>


<?php

}

?>


</table>

</div>


<!-- =====================================================
     RETURN HISTORY
     ===================================================== -->

<h2 class="section-title">

    🕘 My Return History

</h2>


<div class="table-box">

<table>


<tr>

    <th>#</th>

    <th>Book</th>

    <th>Issue Date</th>

    <th>Due Date</th>

    <th>Return Date</th>

    <th>Fine</th>

    <th>Payment</th>

    <th>Method</th>

    <th>Returned By</th>

</tr>


<?php

if (
    count($history) == 0
) {

?>

<tr>

    <td
        colspan="9"
        style="
            text-align:center;
            padding:30px;
        "
    >

        📭 No return history.

    </td>

</tr>

<?php

}

$number = 1;

foreach (
    $history
    as $history_row
) {

?>


<tr>


<td>

    <?php
    echo $number++;
    ?>

</td>


<td>

    📚

    <?php
    echo htmlspecialchars(
        $history_row['book_name']
    );
    ?>

</td>


<td>

    <?php
    echo date(
        "d-m-Y",
        strtotime(
            $history_row['issue_date']
        )
    );
    ?>

</td>


<td>

    <?php
    echo date(
        "d-m-Y",
        strtotime(
            $history_row['due_date']
        )
    );
    ?>

</td>


<td>

    <?php

    if (
        !empty(
            $history_row['return_date']
        )
    ) {

        echo date(
            "d-m-Y",
            strtotime(
                $history_row['return_date']
            )
        );

    } else {

        echo "-";

    }

    ?>

</td>


<td>

<?php

if (
    $history_row['fine'] > 0
) {

    echo
        "<span class='fine'>
        ₹" .
        number_format(
            $history_row['fine'],
            2
        ) .
        "</span>";

} else {

    echo
        "<span class='no-fine'>
        No Fine
        </span>";
}

?>

</td>


<td>

<?php

if (
    $history_row['payment_status']
    == "Paid"
) {

    echo
        "<span class='paid'>
        ✅ Paid
        </span>";

} else {

    echo htmlspecialchars(
        $history_row['payment_status']
    );

}

?>

</td>


<td>

<?php

echo
    !empty(
        $history_row['payment_method']
    )
    ?
    htmlspecialchars(
        $history_row['payment_method']
    )
    :
    "-";

?>

</td>


<td>

<?php

echo htmlspecialchars(
    $history_row['returned_by']
    ??
    $student_name
);

?>

</td>


</tr>


<?php

}

?>


</table>

</div>


</div>


<!-- =====================================================
     JAVASCRIPT
     ===================================================== -->

<script>


/* =====================================================
   SHOW GPAY BOX
   ===================================================== */

function showGPay(id)
{

    var box =
        document.getElementById(
            "gpay_" + id
        );

    if (!box) {

        return;

    }


    if (
        box.style.display === "none" ||
        box.style.display === ""
    ) {

        box.style.display =
            "block";

    } else {

        box.style.display =
            "none";
    }

}


/* =====================================================
   ENABLE SUBMIT AFTER SCREENSHOT
   ===================================================== */

function enableSubmit(id)
{

    var input =
        document.getElementById(
            "proof_" + id
        );

    var button =
        document.getElementById(
            "submit_" + id
        );

    var preview =
        document.getElementById(
            "preview_" + id
        );


    if (
        input.files &&
        input.files.length > 0
    ) {

        var file =
            input.files[0];


        /* ---------------------------------------------
           CHECK IMAGE
           --------------------------------------------- */

        if (
            !file.type.startsWith(
                "image/"
            )
        ) {

            alert(
                "Please select a valid image."
            );

            input.value = "";

            button.disabled = true;

            button.innerText =
                "🔒 Upload Screenshot First";

            preview.style.display =
                "none";

            return;
        }


        /* ---------------------------------------------
           ENABLE BUTTON
           --------------------------------------------- */

        button.disabled =
            false;

        button.innerText =
            "✅ Payment Done - Submit";


        /* ---------------------------------------------
           SHOW PREVIEW
           --------------------------------------------- */

        var reader =
            new FileReader();


        reader.onload =
            function(e)
            {

                preview.src =
                    e.target.result;

                preview.style.display =
                    "block";

            };


        reader.readAsDataURL(file);

    } else {

        button.disabled =
            true;

        button.innerText =
            "🔒 Upload Screenshot First";

        preview.style.display =
            "none";
    }

}

</script>


</body>

</html>