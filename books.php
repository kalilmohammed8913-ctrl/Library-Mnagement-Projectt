<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Books</title>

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
margin-bottom:20px;
display:flex;
justify-content:space-between;
}

.btn{
padding:10px 18px;
background:#007bff;
color:white;
text-decoration:none;
border-radius:5px;
font-weight:bold;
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
padding:8px 15px;
text-decoration:none;
border-radius:5px;
}

.delete{
background:#dc3545;
color:white;
padding:8px 15px;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<h2>📚 Manage Books</h2>

<div class="top">

<a href="dashboard.php" class="btn">⬅ Dashboard</a>

<a href="add_book.php" class="btn">➕ Add Book</a>

</div>

<table>

<tr>

<th>ID</th>
<th>Book Name</th>
<th>Author</th>
<th>Category</th>
<th>Quantity</th>
<th>Available</th>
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

<td><?php echo htmlspecialchars($row['book_name']); ?></td>

<td><?php echo htmlspecialchars($row['author_name']); ?></td>

<td><?php echo htmlspecialchars($row['category']); ?></td>

<td><?php echo $row['quantity']; ?></td>

<td><?php echo $row['available']; ?></td>

<td>

<a href="edit_book.php?id=<?php echo $row['id']; ?>" class="edit">
✏ Edit
</a>

&nbsp;

<a href="delete_book.php?id=<?php echo $row['id']; ?>"
class="delete"
onclick="return confirm('Are you sure you want to delete this book?')">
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
<td colspan="7">No Books Available</td>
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