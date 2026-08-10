<?php

include "db.php";
include "navbar.php";

$sql = "SELECT * FROM books";
$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>View Books</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
    margin:0;
}

.container{
    width:95%;
    margin:30px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px #999;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table,th,td{
    border:1px solid #ccc;
}

th{
    background:#007bff;
    color:white;
}

th,td{
    padding:10px;
    text-align:center;
}

.edit{
    color:green;
    font-weight:bold;
    text-decoration:none;
}

.delete{
    color:red;
    font-weight:bold;
    text-decoration:none;
}

.edit:hover,
.delete:hover{
    text-decoration:underline;
}

.dashboard-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#28a745;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.dashboard-btn:hover{
    background:#218838;
}

</style>

</head>

<body>

<div class="container">

<h2>Library Books List</h2>

<table>

<tr>
<th>ID</th>
<th>Book Name</th>
<th>Author Name</th>
<th>Category</th>
<th>Quantity</th>
<th>Available</th>
<th>Action</th>
</tr>

<?php

if(mysqli_num_rows($result)>0)
{
    while($row=mysqli_fetch_assoc($result))
    {
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['book_name']; ?></td>

<td><?php echo $row['author_name']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td><?php echo $row['available']; ?></td>

<td>

<a class="edit"
href="edit_book.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a class="delete"
href="delete_book.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this book?');">
Delete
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

<a href="dashboard.php" class="dashboard-btn">
← Back to Dashboard
</a>

</div>

</body>
</html>