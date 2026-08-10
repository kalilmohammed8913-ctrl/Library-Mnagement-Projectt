<?php

session_start();
include("db.php");

$error = "";

if (isset($_POST['student_login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username == "" || $password == "") {

        $error = "Please enter username and password.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, student_name, register_no
             FROM students
             WHERE username = ?
             AND password = ?"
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

            $student = mysqli_fetch_assoc($result);

            $_SESSION['student_id'] =
                $student['id'];

            $_SESSION['student_name'] =
                $student['student_name'];

            $_SESSION['register_no'] =
                $student['register_no'];

            header("Location: student_dashboard.php");
            exit();

        } else {

            $error = "Invalid username or password.";
        }

        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Student Login</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6f9;
}

.navbar {
    background: #1e293b;
    color: white;
    padding: 18px 35px;
}

.navbar h2 {
    font-size: 23px;
}

.container {
    width: 420px;
    max-width: 90%;
    margin: 80px auto;
}

.login-box {
    background: white;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

.login-box h1 {
    text-align: center;
    color: #1e293b;
    margin-bottom: 8px;
}

.login-box p {
    text-align: center;
    color: #64748b;
    margin-bottom: 25px;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 6px;
    text-align: center;
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 7px;
    color: #334155;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    margin-bottom: 20px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #2563eb;
}

.login-btn {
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

.login-btn:hover {
    background: #1d4ed8;
}

.admin-login {
    display: block;
    text-align: center;
    margin-top: 18px;
    color: #2563eb;
    text-decoration: none;
}

</style>

</head>

<body>

<div class="navbar">

    <h2>
        📚 Library Management System
    </h2>

</div>

<div class="container">

    <div class="login-box">

        <h1>
            👨‍🎓 Student Login
        </h1>

        <p>
            Login to your library account
        </p>

        <?php if ($error != "") { ?>

            <div class="error">
                <?php echo $error; ?>
            </div>

        <?php } ?>

        <form method="POST">

            <label>
                Username
            </label>

            <input
                type="text"
                name="username"
                placeholder="Enter username"
                required
            >

            <label>
                Password
            </label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <button
                type="submit"
                name="student_login"
                class="login-btn"
            >
                Login
            </button>

        </form>

        <a
            href="login.php"
            class="admin-login"
        >
            ← Admin Login
        </a>

    </div>

</div>

</body>

</html>