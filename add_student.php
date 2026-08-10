<?php
include "db.php";

$message = "";
$error = "";

if (isset($_POST['add_student'])) {

    $student_name = trim($_POST['student_name']);
    $register_no  = trim($_POST['register_no']);
    $department   = trim($_POST['department']);
    $phone        = trim($_POST['phone']);
    $email        = trim($_POST['email']);
    $username     = trim($_POST['username']);
    $password     = trim($_POST['password']);

    // Check duplicate register number
    $check = mysqli_prepare($conn, "SELECT id FROM students WHERE register_no = ?");
    mysqli_stmt_bind_param($check, "s", $register_no);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {

        $error = "❌ Register Number already exists!";

    } else {

        // Check duplicate username
        $check_user = mysqli_prepare($conn, "SELECT id FROM students WHERE username = ?");
        mysqli_stmt_bind_param($check_user, "s", $username);
        mysqli_stmt_execute($check_user);
        mysqli_stmt_store_result($check_user);

        if (mysqli_stmt_num_rows($check_user) > 0) {

            $error = "❌ Username already exists!";

        } else {

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO students
                (student_name, register_no, department, phone, email, username, password)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssssss",
                $student_name,
                $register_no,
                $department,
                $phone,
                $email,
                $username,
                $password
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "✅ Student added successfully!";

                // Clear form values
                $student_name = "";
                $register_no = "";
                $department = "";
                $phone = "";
                $email = "";
                $username = "";
                $password = "";

            } else {

                $error = "❌ Database Error: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check_user);
    }

    mysqli_stmt_close($check);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Student</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #eef2ff, #dbeafe);
    min-height: 100vh;
}

.container {
    width: 90%;
    max-width: 650px;
    margin: 40px auto;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #1e3a8a;
}

.back {
    display: inline-block;
    text-decoration: none;
    background: #1e3a8a;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.back:hover {
    background: #172554;
}

label {
    display: block;
    margin-top: 15px;
    margin-bottom: 6px;
    font-weight: bold;
    color: #333;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
}

input:focus {
    outline: none;
    border-color: #2563eb;
}

button {
    width: 100%;
    margin-top: 25px;
    padding: 13px;
    border: none;
    border-radius: 8px;
    background: #2563eb;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.success {
    background: #dcfce7;
    color: #166534;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

</style>

</head>

<body>

<div class="container">

    <a href="dashboard.php" class="back">
        ← Dashboard
    </a>

    <div class="card">

        <h2>👨‍🎓 Add Student</h2>

        <?php if ($message != "") { ?>
            <div class="success">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <?php if ($error != "") { ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <label>Student Name</label>

            <input
                type="text"
                name="student_name"
                value="<?php echo htmlspecialchars($student_name ?? ''); ?>"
                required
            >

            <label>Register Number</label>

            <input
                type="text"
                name="register_no"
                value="<?php echo htmlspecialchars($register_no ?? ''); ?>"
                required
            >

            <label>Department</label>

            <input
                type="text"
                name="department"
                value="<?php echo htmlspecialchars($department ?? ''); ?>"
                required
            >

            <label>Phone</label>

            <input
                type="text"
                name="phone"
                value="<?php echo htmlspecialchars($phone ?? ''); ?>"
            >

            <label>Email</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($email ?? ''); ?>"
            >

            <label>Username</label>

            <input
                type="text"
                name="username"
                value="<?php echo htmlspecialchars($username ?? ''); ?>"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                required
            >

            <button type="submit" name="add_student">
                ➕ Add Student
            </button>

        </form>

    </div>

</div>

</body>
</html>