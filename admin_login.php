<?php

session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username == "" || $password == "") {

        $error = "Please enter username and password.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM admin WHERE username = ? AND password = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $username,
            $password
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $_SESSION['admin'] = $username;

            header("Location: dashboard.php");
            exit();

        } else {

            $error = "Invalid Admin Username or Password.";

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

<title>Admin Login</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {

    min-height: 100vh;

    background: #f4f6f9;

    display: flex;

    justify-content: center;

    align-items: center;

}


/* Login Box */

.login-box {

    width: 400px;

    background: white;

    padding: 40px;

    border-radius: 18px;

    box-shadow: 0 5px 25px rgba(0,0,0,0.12);

    text-align: center;

}


/* Icon */

.icon {

    font-size: 60px;

    margin-bottom: 15px;

}


/* Heading */

h1 {

    color: #172554;

    margin-bottom: 8px;

}

.subtitle {

    color: #64748b;

    margin-bottom: 30px;

}


/* Error */

.error {

    background: #fee2e2;

    color: #b91c1c;

    padding: 12px;

    border-radius: 8px;

    margin-bottom: 20px;

}


/* Input */

.input-group {

    text-align: left;

    margin-bottom: 20px;

}

.input-group label {

    display: block;

    margin-bottom: 8px;

    color: #334155;

    font-weight: bold;

}

.input-group input {

    width: 100%;

    padding: 13px;

    border: 1px solid #cbd5e1;

    border-radius: 8px;

    font-size: 16px;

    outline: none;

}

.input-group input:focus {

    border-color: #2563eb;

}


/* Button */

button {

    width: 100%;

    padding: 14px;

    border: none;

    border-radius: 8px;

    background: #2563eb;

    color: white;

    font-size: 17px;

    font-weight: bold;

    cursor: pointer;

}

button:hover {

    background: #1d4ed8;

}


/* Back */

.back {

    display: block;

    margin-top: 20px;

    color: #2563eb;

    text-decoration: none;

}

.back:hover {

    text-decoration: underline;

}


</style>

</head>


<body>


<div class="login-box">


    <div class="icon">
        👨‍💼
    </div>


    <h1>
        Admin Login
    </h1>


    <p class="subtitle">
        Library Management System
    </p>


    <?php if ($error != "") { ?>

        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php } ?>


    <form method="POST">


        <div class="input-group">

            <label>
                Username
            </label>

            <input
                type="text"
                name="username"
                placeholder="Enter admin username"
                required
            >

        </div>


        <div class="input-group">

            <label>
                Password
            </label>

            <input
                type="password"
                name="password"
                placeholder="Enter admin password"
                required
            >

        </div>


        <button type="submit" name="login">
            🔐 Login
        </button>


    </form>


    <a href="index.php" class="back">
        ← Back to Home
    </a>


</div>


</body>

</html>