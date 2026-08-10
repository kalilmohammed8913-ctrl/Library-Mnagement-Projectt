<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location: books.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM books WHERE id='$id'");

if(mysqli_num_rows($result)==0)
{
    die("Book Not Found");
}

$book = mysqli_fetch_assoc($result);

$message="";

if(isset($_POST['update']))
{
    $book_name = mysqli_real_escape_string($conn,$_POST['book_name']);
    $author_name = mysqli_real_escape_string($conn,$_POST['author_name']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $quantity = (int)$_POST['quantity'];
    $available = (int)$_POST['available'];

    $sql = "UPDATE books SET
            book_name='$book_name',
            author_name='$author_name',
            category='$category',
            quantity='$quantity',
            available='$available'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location: books.php");
        exit();
    }
    else
    {
        $message="Error : ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Book</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f6f9;
}

.container{
width:500px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,.2);
}

h2{
text-align:center;
color:#007bff;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:6px;
}

button{
width:100%;
padding:12px;
background:#007bff;
color:white;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#0056b3;
}

.error{
background:#f8d7da;
color:#721c24;
padding:10px;
margin-bottom:15px;
border-radius:5px;
text-align:center;
}

.back{
display:block;
margin-top:20px;
text-align:center;
background:#28a745;
color:white;
padding:10px;
text-decoration:none;
border-radius:6px;
}

</style>

</head>

<body>

<div class="container">

<h2>✏ Edit Book</h2>

<?php
if($message!="")
{
    echo "<div class='error'>$message</div>";
}
?>

<form method="POST">

<input type="text" name="book_name"
value="<?php echo htmlspecialchars($book['book_name']); ?>" required>

<input type="text" name="author_name"
value="<?php echo htmlspecialchars($book['author_name']); ?>" required>

<input type="text" name="category"
value="<?php echo htmlspecialchars($book['category']); ?>" required>

<input type="number" name="quantity"
value="<?php echo $book['quantity']; ?>" required>

<input type="number" name="available"
value="<?php echo $book['available']; ?>" required>
<button type="submit" name="update">
💾 Update Book
</button>

</form>

<a href="books.php" class="back">
⬅ Back to Manage Books
</a>

</div>

</body>
</html>