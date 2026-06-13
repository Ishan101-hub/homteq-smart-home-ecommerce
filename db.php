<?php

$dbhost = "localhost"; // Host name
$dbuser = "root"; // Mysql username
$dbpass = ""; // Mysql password
$dbname = "w2120028_0" ; // Database name

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if(!$conn){
    die("Connection failed: ".mysqli_connect_error($conn));
}

mysqli_select_db($conn, $dbname);

// mysqli_close($conn);

?>