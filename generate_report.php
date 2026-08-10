<?php

session_start();

include "db.php";


if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}


require_once('tcpdf/tcpdf.php');



$pdf = new TCPDF();


$pdf->AddPage();



$pdf->SetFont('helvetica','B',16);


$pdf->Cell(
0,
10,
'Library Management Report',
0,
1,
'C'
);



$pdf->Ln(10);



// Books


$pdf->SetFont('helvetica','',11);


$pdf->Write(
0,
"BOOK DETAILS\n\n"
);



$result=mysqli_query(

$conn,

"SELECT * FROM books"

);



while($row=mysqli_fetch_assoc($result))
{


$pdf->Write(

0,

"Book Name : ".$row['book_name'].
"\nAvailable : ".$row['available'].
"\n\n"

);


}




// Students


$pdf->Ln(10);


$pdf->Write(

0,

"STUDENT DETAILS\n\n"

);



$result=mysqli_query(

$conn,

"SELECT * FROM students"

);



while($row=mysqli_fetch_assoc($result))
{


$pdf->Write(

0,

"Name : ".$row['student_name'].
"\nRegister No : ".$row['register_no'].
"\nDepartment : ".$row['department'].
"\n\n"

);


}




// Issue Details


$pdf->Ln(10);


$pdf->Write(

0,

"ISSUE DETAILS\n\n"

);



$result=mysqli_query(

$conn,

"SELECT

students.student_name,

books.book_name,

issue_books.issue_date,

issue_books.status


FROM issue_books


JOIN students

ON issue_books.student_id=students.id


JOIN books

ON issue_books.book_id=books.id"

);



while($row=mysqli_fetch_assoc($result))
{


$pdf->Write(

0,

"Student : ".$row['student_name'].
"\nBook : ".$row['book_name'].
"\nDate : ".$row['issue_date'].
"\nStatus : ".$row['status'].
"\n\n"

);


}



$pdf->Output(

'library_report.pdf',

'I'

);


?>