<?php

session_start();


// Clear all sessions

session_unset();

session_destroy();


// Back to common login page

header("Location: login.php");

exit();

?>