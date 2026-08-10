<?php

session_start();

include "db.php";


if(!isset($_SESSION['student_id']))
{
    header("Location: student_login.php");
    exit();
}


require_once('tcpdf/tcpdf.php');


$student_id = $_SESSION['student_id'];



// Student Details

$student = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM students WHERE id='$student_id'"
    )
);



// Create PDF

$pdf = new TCPDF();

$pdf->SetCreator("Library Management System");

$pdf->SetTitle("Student Book History");

$pdf->AddPage();



$pdf->SetFont(
    'helvetica',
    'B',
    16
);


$pdf->Cell(
    0,
    10,
    'Student Book History Report',
    0,
    1,
    'C'
);



$pdf->Ln(5);



$pdf->SetFont(
    'helvetica',
    '',
    11
);


$pdf->Cell(
    0,
    8,
    'Student Name : '.$student['student_name'],
    0,
    1
);


$pdf->Cell(
    0,
    8,
    'Register No : '.$student['register_no'],
    0,
    1
);


$pdf->Cell(
    0,
    8,
    'Department : '.$student['department'],
    0,
    1
);



$pdf->Ln(10);



$html = '

<table border="1" cellpadding="5">

<tr>

<th><b>Book Name</b></th>

<th><b>Issue Date</b></th>

<th><b>Due Date</b></th>

<th><b>Status</b></th>

</tr>

';



$result = mysqli_query(
$conn,
"SELECT issue_books.*, books.book_name

FROM issue_books

JOIN books

ON issue_books.book_id = books.id

WHERE issue_books.student_id='$student_id'"
);



while($row=mysqli_fetch_assoc($result))
{


$html .= '

<tr>

<td>'.$row['book_name'].'</td>

<td>'.$row['issue_date'].'</td>

<td>'.$row['due_date'].'</td>

<td>'.$row['status'].'</td>

</tr>

';


}



$html .= '</table>';



$pdf->writeHTML($html);



$pdf->Output(
'Student_History.pdf',
'I'
);


?>
