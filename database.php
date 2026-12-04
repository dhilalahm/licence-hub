<?php

date_default_timezone_set('Asia/Qatar');

$host = $_SERVER['SERVER_NAME'];
  
   if ($host == "localhost" || $host == "127.0.0.1") {
    // Settings for your computer (XAMPP)
     $servername = "localhost";
     $username = "root";
     $password = "";
     $dbname = "name";
   } else {
     // Settings for the UKM Qatar server
     $servername = "labserver";
     $username = "username";
     $password = "your_password_here";
     $dbname = "QA0067";
   }
?>