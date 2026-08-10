<?php
session_start();
include("db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: books.php");
    exit();
}

$id = (int)$_GET['id'];

// Check whether the book exists
$check = mysqli_query($conn, "SELECT * FROM books WHERE id='$id'");

if (mysqli_num_rows($check) == 0) {
    echo "<script>
            alert('Book not found!');
            window.location='books.php';
          </script>";
    exit();
}

// Delete the book
if (mysqli_query($conn, "DELETE FROM books WHERE id='$id'")) {
    echo "<script>
            alert('Book deleted successfully!');
            window.location='books.php';
          </script>";
} else {
    echo "<script>
            alert('Error deleting book!');
            window.location='books.php';
          </script>";
}
?>