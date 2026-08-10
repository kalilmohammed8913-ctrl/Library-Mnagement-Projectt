<?php

include "db.php";
include "navbar.php";


if(isset($_GET['id']))
{

    $id = $_GET['id'];


    $sql = "SELECT 
            issue_books.id,
            students.student_name,
            books.book_name,
            issue_books.fine,
            issue_books.payment_status

            FROM issue_books

            JOIN students
            ON issue_books.student_id = students.id

            JOIN books
            ON issue_books.book_id = books.id

            WHERE issue_books.id='$id'";


    $result = mysqli_query($conn,$sql);

    $data = mysqli_fetch_assoc($result);



    if(!$data)
    {
        echo "Invalid Record";
        exit();
    }



    if(isset($_POST['pay']))
    {

        $date = date("Y-m-d");


        mysqli_query($conn,

        "UPDATE issue_books

        SET payment_status='Paid',

        payment_date='$date'

        WHERE id='$id'"

        );


        echo "<script>

        alert('Payment Completed Successfully');

        window.location='view_issued_books.php';

        </script>";

    }


}


?>


<!DOCTYPE html>
<html>

<head>

<title>Pay Fine</title>


<style>

body{

font-family:Arial;
background:#f2f2f2;

}


.container{

width:450px;
margin:50px auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px gray;
text-align:center;

}


img{

width:250px;
margin:20px;

}


button{

width:100%;
padding:12px;
background:#28a745;
color:white;
border:none;
border-radius:5px;
font-size:16px;

}


</style>


</head>


<body>


<div class="container">


<h2>Fine Payment</h2>


<h3>
Student :
<?php echo $data['student_name']; ?>
</h3>


<h3>
Book :
<?php echo $data['book_name']; ?>
</h3>


<h2>
Fine Amount :
₹<?php echo $data['fine']; ?>
</h2>


<?php

$amount = $data['fine'];

$upi = "kalilmohammed8913-1@oksbi";


$upi_link = "upi://pay?pa=".$upi."&pn=Library&am=".$amount."&cu=INR";


$qr = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=".urlencode($upi_link);


?>


<img src="<?php echo $qr; ?>">


<form method="post">


<button name="pay">

Payment Completed

</button>


</form>


</div>


</body>

</html>