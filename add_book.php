```php
<?php

session_start();
include("db.php");


// Admin login check
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}


$message = "";
$error = "";


// Add Book
if (isset($_POST['add_book'])) {

    $book_name   = trim($_POST['book_name']);
    $author_name = trim($_POST['author_name']);
    $category    = trim($_POST['category']);
    $quantity    = intval($_POST['quantity']);


    // Validation
    if ($book_name == "" || $author_name == "" || $category == "" || $quantity <= 0) {

        $error = "Please fill all fields correctly.";

    } else {

        // Initially available = quantity
        $available = $quantity;


        // Insert book
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO books
            (book_name, author_name, category, quantity, available)
            VALUES (?, ?, ?, ?, ?)"
        );


        mysqli_stmt_bind_param(
            $stmt,
            "sssii",
            $book_name,
            $author_name,
            $category,
            $quantity,
            $available
        );


        if (mysqli_stmt_execute($stmt)) {

            $message = "Book added successfully!";

        } else {

            $error = "Error: " . mysqli_error($conn);
        }


        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Book - Library Management</title>


<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}


body {
    background: #f1f5f9;
}


/* Navbar */

.navbar {
    background: #1e293b;
    color: white;
    padding: 18px 35px;

    display: flex;
    justify-content: space-between;
    align-items: center;
}


.navbar h2 {
    font-size: 22px;
}


.back {
    color: white;
    text-decoration: none;
    background: #475569;

    padding: 9px 16px;

    border-radius: 6px;
}


.back:hover {
    background: #64748b;
}


/* Container */

.container {
    width: 500px;
    max-width: 90%;

    margin: 50px auto;
}


/* Form Box */

.box {
    background: white;

    padding: 30px;

    border-radius: 12px;

    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}


h1 {
    text-align: center;

    margin-bottom: 25px;

    color: #1e293b;
}


/* Labels */

label {
    display: block;

    margin-bottom: 7px;

    font-weight: bold;

    color: #334155;
}


/* Inputs */

input {
    width: 100%;

    padding: 12px;

    margin-bottom: 18px;

    border: 1px solid #cbd5e1;

    border-radius: 6px;

    font-size: 15px;
}


input:focus {
    outline: none;

    border-color: #2563eb;
}


/* OK Button */

.ok-btn {
    width: 100%;

    padding: 13px;

    background: #2563eb;

    color: white;

    border: none;

    border-radius: 7px;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;
}


.ok-btn:hover {
    background: #1d4ed8;
}


/* Success */

.message {
    background: #dcfce7;

    color: #166534;

    padding: 12px;

    border-radius: 6px;

    margin-bottom: 18px;

    text-align: center;
}


/* Error */

.error {
    background: #fee2e2;

    color: #991b1b;

    padding: 12px;

    border-radius: 6px;

    margin-bottom: 18px;

    text-align: center;
}


/* View Books */

.view-btn {
    display: block;

    text-align: center;

    margin-top: 15px;

    padding: 11px;

    background: #64748b;

    color: white;

    text-decoration: none;

    border-radius: 6px;
}


.view-btn:hover {
    background: #475569;
}


/* Mobile */

@media(max-width: 600px) {

    .navbar {
        padding: 15px 20px;
    }

    .navbar h2 {
        font-size: 18px;
    }

}

</style>

</head>


<body>


<!-- Navbar -->

<div class="navbar">

    <h2>
        📚 Library Management
    </h2>


    <a href="dashboard.php" class="back">
        ← Dashboard
    </a>

</div>



<!-- Main -->

<div class="container">

    <div class="box">


        <h1>
            ➕ Add Book
        </h1>



        <?php if ($message != "") { ?>

            <div class="message">

                <?php echo $message; ?>

            </div>

        <?php } ?>



        <?php if ($error != "") { ?>

            <div class="error">

                <?php echo $error; ?>

            </div>

        <?php } ?>



        <!-- Form -->

        <form method="POST">


            <!-- Book Name -->

            <label>
                Book Name
            </label>

            <input
                type="text"
                name="book_name"
                placeholder="Enter book name"
                required
            >



            <!-- Author -->

            <label>
                Author Name
            </label>

            <input
                type="text"
                name="author_name"
                placeholder="Enter author name"
                required
            >



            <!-- Category -->

            <label>
                Category
            </label>

            <input
                type="text"
                name="category"
                placeholder="Enter category"
                required
            >



            <!-- Quantity -->

            <label>
                Quantity
            </label>

            <input
                type="number"
                name="quantity"
                min="1"
                placeholder="Enter quantity"
                required
            >



            <!-- OK -->

            <button
                type="submit"
                name="add_book"
                class="ok-btn"
            >
                OK / Add Book
            </button>


        </form>



        <!-- View Books -->

        <a
            href="view_books.php"
            class="view-btn"
        >
            📚 View All Books
        </a>


    </div>

</div>


</body>

</html>
