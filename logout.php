<?php
session_start(); 

// Hủy session
session_unset(); 
session_destroy(); 


header("Location: index.php");
exit();
?>
