<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gnanamani College of Technology - Library</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;

            background: linear-gradient(
                135deg,
                #667eea,
                #764ba2
            );

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
        }


        .container {
            width: 100%;
            max-width: 850px;

            background: white;

            border-radius: 25px;

            padding: 55px 40px;

            text-align: center;

            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }


        /* LOGO */

        .logo {
            font-size: 65px;

            margin-bottom: 15px;
        }


        /* WELCOME */

        .welcome {
            font-size: 22px;

            color: #667eea;

            font-weight: bold;

            margin-bottom: 12px;
        }


        /* COLLEGE NAME */

        h1 {
            font-size: 32px;

            color: #222;

            margin-bottom: 10px;

            letter-spacing: 1px;
        }


        /* LIBRARY */

        .library {
            font-size: 25px;

            color: #764ba2;

            font-weight: bold;

            margin-bottom: 45px;
        }


        /* LOGIN CONTAINER */

        .login-container {
            display: flex;

            justify-content: center;

            gap: 30px;

            flex-wrap: wrap;
        }


        /* LOGIN CARD */

        .login-card {
            width: 300px;

            padding: 30px 25px;

            background: #f7f8ff;

            border-radius: 18px;

            border: 1px solid #eeeeee;

            box-shadow: 0 8px 20px rgba(0,0,0,0.08);

            transition: 0.3s;
        }


        .login-card:hover {
            transform: translateY(-7px);

            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }


        .login-icon {
            font-size: 50px;

            margin-bottom: 12px;
        }


        .login-card h2 {
            color: #333;

            margin-bottom: 20px;
        }


        /* BUTTON */

        .login-btn {
            display: block;

            padding: 13px;

            background: linear-gradient(
                135deg,
                #667eea,
                #764ba2
            );

            color: white;

            text-decoration: none;

            border-radius: 10px;

            font-size: 16px;

            font-weight: bold;

            transition: 0.3s;
        }


        .login-btn:hover {
            transform: scale(1.04);

            box-shadow: 0 8px 18px rgba(102,126,234,0.4);
        }


        /* FOOTER */

        .footer {
            margin-top: 40px;

            color: #999;

            font-size: 13px;
        }


        /* MOBILE */

        @media(max-width: 650px) {

            .container {
                padding: 40px 20px;
            }

            h1 {
                font-size: 25px;
            }

            .library {
                font-size: 22px;
            }

            .login-card {
                width: 100%;
            }

        }

    </style>

</head>


<body>


<div class="container">


    <!-- LOGO -->

    <div class="logo">
        📚
    </div>


    <!-- WELCOME -->

    <div class="welcome">
        Welcome To All
    </div>


    <!-- COLLEGE -->

    <h1>
        GNANAMANI COLLEGE OF TECHNOLOGY
    </h1>


    <!-- LIBRARY -->

    <div class="library">
        📚 Library
    </div>


    <!-- LOGIN -->

    <div class="login-container">


        <!-- ADMIN -->

        <div class="login-card">

            <div class="login-icon">
                👨‍💼
            </div>

            <h2>
                Admin
            </h2>

            <a href="admin_login.php" class="login-btn">
                Admin Login
            </a>

        </div>


        <!-- STUDENT -->

        <div class="login-card">

            <div class="login-icon">
                👨‍🎓
            </div>

            <h2>
                Student
            </h2>

            <a href="student_login.php" class="login-btn">
                Student Login
            </a>

        </div>


    </div>


    <!-- FOOTER -->

    <div class="footer">
        Library Management System © 2026
    </div>


</div>


</body>
</html>
```
