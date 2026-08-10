<?php

session_start();

include "db.php";


if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}



$student_id = $_SESSION['student_id'];



if(isset($_GET['id']))
{

$id = $_GET['id'];



mysqli_query(
$conn,

"UPDATE issue_books

SET payment_status='Pending Verification'

WHERE id='$id'

AND student_id='$student_id'"

);



echo "

<script>

alert('Payment request sent to Admin');

window.location='student_payment.php';

</script>

";


}


?>