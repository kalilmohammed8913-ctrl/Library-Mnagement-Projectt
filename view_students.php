<?php
session_start();
include("db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$search = "";

$sql = "SELECT * FROM students";

if (isset($_GET['search']) && $_GET['search'] != "") {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT * FROM students
            WHERE student_name LIKE '%$search%'
            OR register_no LIKE '%$search%'
            OR department LIKE '%$search%'";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>View Students</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f6f9;
}

.container{
width:95%;
margin:30px auto;
}

h2{
text-align:center;
color:#007bff;
margin-bottom:20px;
}

.top{
display:flex;
justify-content:space-between;
margin-bottom:20px;
}

.btn{
background:#007bff;
color:white;
padding:10px 20px;
text-decoration:none;
border-radius:5px;
font-weight:bold;
}

.search-box{
text-align:right;
margin-bottom:20px;
}

.search-box input{
padding:10px;
width:250px;
}

.search-box button{
padding:10px 15px;
background:#28a745;
color:white;
border:none;
cursor:pointer;
}

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 5px 15px rgba(0,0,0,.15);
}

th{
background:#007bff;
color:white;
padding:12px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

.edit{
background:#28a745;
color:white;
padding:8px 12px;
text-decoration:none;
border-radius:5px;
}

.delete{
background:#dc3545;
color:white;
padding:8px 12px;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<h2>👨‍🎓 Student List</h2>

<div class="top">

<a href="dashboard.php" class="btn">
⬅ Dashboard
</a>

<a href="add_student.php" class="btn">
➕ Add Student
</a>

</div>

<form method="GET" class="search-box">

<input
type="text"
name="search"
placeholder="Search Student..."
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">Search</button>

</form>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Register No</th>
<th>Department</th>
<th>Phone</th>
<th>Email</th>
<th>Username</th>
<th>Action</th>

</tr>
<?php

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['student_name']); ?></td>

<td><?php echo htmlspecialchars($row['register_no']); ?></td>

<td><?php echo htmlspecialchars($row['department']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['username']); ?></td>

<td>

<a href="edit_student.php?id=<?php echo $row['id']; ?>" class="edit">
✏ Edit
</a>

&nbsp;

<a href="delete_student.php?id=<?php echo $row['id']; ?>"
class="delete"
onclick="return confirm('Are you sure you want to delete this student?')">
🗑 Delete
</a>

</td>

</tr>

<?php
    }
}
else
{
?>

<tr>

<td colspan="8">
No Students Found
</td>

</tr>

<?php
}
?>

</table>

<br>

<a href="dashboard.php" class="btn">
⬅ Back to Dashboard
</a>

</div>

</body>
</html>