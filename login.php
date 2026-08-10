<?php

session_start();

include("db.php");

$error = "";


// ==========================================
// ALREADY LOGGED IN
// ==========================================

if (isset($_SESSION['admin'])) {

    header("Location: dashboard.php");
    exit();

}


// ==========================================
// ADMIN LOGIN
// ==========================================

if (isset($_POST['login'])) {

    $username =
        trim($_POST['username']);

    $password =
        trim($_POST['password']);

    $role =
        $_POST['role'];


    // ======================================
    // ADMIN ONLY
    // ======================================

    if ($role == "admin") {

        $stmt = mysqli_prepare(
            $conn,

            "SELECT *
             FROM admin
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


        $result =
            mysqli_stmt_get_result($stmt);


        if (
            mysqli_num_rows($result) == 1
        ) {

            $admin =
                mysqli_fetch_assoc($result);


            // ==================================
            // ADMIN SESSION
            // ==================================

            $_SESSION['admin'] =
                $admin['username'];

            $_SESSION['role'] =
                "admin";


            mysqli_stmt_close($stmt);


            // ONLY ADMIN DASHBOARD

            header(
                "Location: dashboard.php"
            );

            exit();

        } else {

            $error =
                "Invalid Admin Username or Password.";

        }


        mysqli_stmt_close($stmt);

    }

    // ======================================
    // STUDENT LOGIN
    // ======================================

    elseif ($role == "student") {

        $stmt = mysqli_prepare(
            $conn,

            "SELECT *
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


        $result =
            mysqli_stmt_get_result($stmt);


        if (
            mysqli_num_rows($result) == 1
        ) {

            $student =
                mysqli_fetch_assoc($result);


            $_SESSION['student_id'] =
                $student['id'];

            $_SESSION['student_name'] =
                $student['student_name'];

            $_SESSION['role'] =
                "student";


            mysqli_stmt_close($stmt);


            header(
                "Location: student_dashboard.php"
            );

            exit();

        } else {

            $error =
                "Invalid Student Username or Password.";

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

<title>
Library Management Login
</title>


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


.login-box {

    width: 380px;

    background: white;

    padding: 35px;

    border-radius: 12px;

    box-shadow:
        0 5px 20px rgba(0,0,0,0.1);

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


label {

    display: block;

    margin-bottom: 7px;

    color: #334155;

    font-weight: bold;

}


input,
select {

    width: 100%;

    padding: 11px;

    border: 1px solid #cbd5e1;

    border-radius: 6px;

    margin-bottom: 18px;

    outline: none;

}


input:focus,
select:focus {

    border-color: #2563eb;

}


button {

    width: 100%;

    padding: 12px;

    border: none;

    border-radius: 6px;

    background: #2563eb;

    color: white;

    font-size: 16px;

    cursor: pointer;

}


button:hover {

    background: #1d4ed8;

}


.error {

    background: #fee2e2;

    color: #b91c1c;

    padding: 10px;

    border-radius: 6px;

    margin-bottom: 18px;

    text-align: center;

}


</style>

</head>


<body>


<div class="login-box">


<h1>

    📚 Library Login

</h1>


<p>

    Admin / Student Login

</p>


<?php if ($error != "") { ?>

<div class="error">

    <?php echo $error; ?>

</div>

<?php } ?>


<form method="POST">


<label>

    Login As

</label>


<select
    name="role"
    required
>


<option value="">

    Select Role

</option>


<option value="admin">

    Admin

</option>


<option value="student">

    Student

</option>


</select>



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
    name="login"
>

    Login

</button>


</form>


</div>


</body>

</html>