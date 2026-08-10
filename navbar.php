<?php

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

?>


<style>

.navbar{

background:#007bff;

color:white;

padding:15px 30px;

display:flex;

justify-content:space-between;

align-items:center;

}


.navbar a{

color:white;

text-decoration:none;

margin-left:15px;

font-weight:bold;

}


.logo{

font-size:22px;

font-weight:bold;

}


.logout{

background:red;

padding:8px 15px;

border-radius:5px;

}


</style>



<div class="navbar">


<div class="logo">

📚 Library Management System

</div>



<div>


<?php


if(isset($_SESSION['admin']))
{

echo "


<a href='dashboard.php'>
Dashboard
</a>


<a href='logout.php' class='logout'>
Logout
</a>


";

}


else if(isset($_SESSION['student_id']))
{


echo "


<a href='student_dashboard.php'>
Dashboard
</a>


<a href='student_books.php'>
Books
</a>


<a href='logout.php' class='logout'>
Logout
</a>


";


}


?>


</div>


</div>