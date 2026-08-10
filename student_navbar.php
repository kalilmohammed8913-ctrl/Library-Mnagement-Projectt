<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

.navbar{
background:#007bff;
padding:15px 30px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
color:white;
font-size:24px;
font-weight:bold;
text-decoration:none;
}

.menu a{
color:white;
text-decoration:none;
margin-left:20px;
font-size:16px;
font-weight:bold;
transition:.3s;
}

.menu a:hover{
color:yellow;
}

</style>

</head>

<body>

<div class="navbar">

<a href="student_dashboard.php" class="logo">
📚 Student Panel
</a>

<div class="menu">

<a href="student_dashboard.php">Dashboard</a>

<a href="student_books.php">View Books</a>

<a href="student_history.php">History</a>

<a href="student_profile.php">Profile</a>

<a href="payment.php">Payment</a>

<a href="logout.php">Logout</a>

</div>

</div>

</body>
</html>