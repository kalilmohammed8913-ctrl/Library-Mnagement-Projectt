<?php
session_start();
include("db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");

if (mysqli_num_rows($result) == 0) {
    header("Location: view_students.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $register_no = mysqli_real_escape_string($conn, $_POST['register_no']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    mysqli_query($conn,"
    UPDATE students SET
    student_name='$student_name',
    register_no='$register_no',
    department='$department',
    phone='$phone',
    email='$email',
    username='$username'
    WHERE id='$id'
    ");

    header("Location:view_students.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
}

.container{
width:500px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px gray;
}

input{
width:100%;
padding:12px;
margin:10px 0;
}

button{
width:100%;
padding:12px;
background:#007bff;
color:white;
border:none;
cursor:pointer;
}

a{
display:block;
margin-top:15px;
text-align:center;
text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h2 align="center">Edit Student</h2>

<form method="POST">

<input type="text" name="student_name" value="<?php echo $row['student_name']; ?>" required>

<input type="text" name="register_no" value="<?php echo $row['register_no']; ?>" required>

<input type="text" name="department" value="<?php echo $row['department']; ?>" required>

<input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

<input type="email" name="email" value="<?php echo $row['email']; ?>" required>

<input type="text" name="username" value="<?php echo $row['username']; ?>" required>

<button name="update">Update Student</button>

</form>

<a href="view_students.php">⬅ Back</a>

</div>

</body>
</html>