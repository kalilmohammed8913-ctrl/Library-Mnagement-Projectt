<?php
session_start();
include("db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid payment request.");
}

$issue_id = intval($_GET['id']);

/*
    Get issue details
*/
$sql = "
    SELECT 
        i.id,
        i.student_id,
        i.book_id,
        i.issue_date,
        i.due_date,
        i.return_date,
        i.fine,
        i.status,
        i.payment_status,
        i.payment_date,
        i.payment_proof,
        i.payment_method,
        b.title
    FROM issue_books i
    LEFT JOIN books b ON i.book_id = b.id
    WHERE i.id = ?
    AND i.student_id = ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $issue_id, $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$issue = mysqli_fetch_assoc($result);

if (!$issue) {
    die("Payment record not found.");
}

$fine = intval($issue['fine']);

if ($fine <= 0) {
    die("No fine amount to pay.");
}

if ($issue['payment_status'] == "Paid") {
    $already_paid = true;
} else {
    $already_paid = false;
}

$error = "";

if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pay Fine - Library Management</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
}

.container {
    width: 90%;
    max-width: 1000px;
    margin: 40px auto;
}

.card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.10);
}

h1 {
    text-align: center;
    color: #1e293b;
    margin-bottom: 30px;
}

.details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 25px;
}

.detail-box {
    background: #f8fafc;
    padding: 15px;
    border-radius: 10px;
}

.detail-box strong {
    color: #334155;
}

.fine {
    background: #fee2e2;
    color: #b91c1c;
    font-size: 25px;
    font-weight: bold;
    text-align: center;
    padding: 18px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.payment-area {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    align-items: center;
}

.qr-section {
    text-align: center;
}

.qr-section img {
    width: 280px;
    height: 280px;
    object-fit: contain;
    border: 5px solid #e2e8f0;
    border-radius: 15px;
    padding: 10px;
    background: white;
}

.scan-text {
    margin-top: 15px;
    color: #475569;
    font-weight: bold;
}

.form-section {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
}

label {
    display: block;
    margin-top: 15px;
    margin-bottom: 7px;
    font-weight: bold;
    color: #334155;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
}

input[type="file"] {
    background: white;
}

button {
    width: 100%;
    margin-top: 20px;
    padding: 14px;
    border: none;
    border-radius: 8px;
    background: #2563eb;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.back {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #2563eb;
}

.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.paid {
    background: #dcfce7;
    color: #15803d;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
}

.pending {
    background: #fef3c7;
    color: #92400e;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
}

@media(max-width: 700px) {

    .details,
    .payment-area {
        grid-template-columns: 1fr;
    }

    .qr-section img {
        width: 240px;
        height: 240px;
    }

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>💳 Pay Library Fine</h1>

<?php if ($error != ""): ?>

<div class="error">
    <?php echo $error; ?>
</div>

<?php endif; ?>


<div class="details">

    <div class="detail-box">
        <strong>Book:</strong><br>
        <?php echo htmlspecialchars($issue['title']); ?>
    </div>

    <div class="detail-box">
        <strong>Issue Date:</strong><br>
        <?php echo htmlspecialchars($issue['issue_date']); ?>
    </div>

    <div class="detail-box">
        <strong>Due Date:</strong><br>
        <?php echo htmlspecialchars($issue['due_date']); ?>
    </div>

    <div class="detail-box">
        <strong>Status:</strong><br>
        <?php echo htmlspecialchars($issue['status']); ?>
    </div>

</div>


<div class="fine">

    Fine Amount: ₹<?php echo number_format($fine); ?>

</div>


<?php if ($already_paid): ?>

<div class="paid">

    ✅ Payment Already Completed

    <br><br>

    Payment Date:
    <?php echo htmlspecialchars($issue['payment_date']); ?>

</div>

<?php elseif ($issue['payment_status'] == "Pending Verification"): ?>

<div class="pending">

    ⏳ Payment submitted successfully.

    <br><br>

    Waiting for admin verification.

</div>

<?php else: ?>


<div class="payment-area">


<!-- QR SECTION -->

<div class="qr-section">

    <h2>Scan & Pay</h2>

    <img
        src="qr/gpay_qr.png"
        alt="GPay QR Code"
    >

    <div class="scan-text">

        Open Google Pay<br>
        Scan this QR Code<br>
        Pay ₹<?php echo number_format($fine); ?>

    </div>

</div>


<!-- PAYMENT FORM -->

<div class="form-section">

    <h2>Payment Details</h2>

    <p>
        After completing the payment, enter your
        transaction details below.
    </p>

    <form
        action="process_payment.php"
        method="POST"
        enctype="multipart/form-data"
    >

        <input
            type="hidden"
            name="issue_id"
            value="<?php echo $issue_id; ?>"
        >


        <input
            type="hidden"
            name="amount"
            value="<?php echo $fine; ?>"
        >


        <label>
            Payment Method
        </label>

        <input
            type="text"
            value="Google Pay"
            readonly
        >


        <label>
            UTR / Transaction ID
        </label>

        <input
            type="text"
            name="transaction_id"
            placeholder="Enter UTR / Transaction ID"
            required
        >


        <label>
            Payment Screenshot
        </label>

        <input
            type="file"
            name="payment_proof"
            accept="image/*"
            required
        >


        <button type="submit">

            ✅ Submit Payment

        </button>

    </form>

</div>

</div>

<?php endif; ?>


<a class="back" href="student_dashboard.php">

← Back to Student Dashboard

</a>

</div>

</div>

</body>

</html>