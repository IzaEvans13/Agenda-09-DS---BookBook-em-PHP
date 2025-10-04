<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "BookBook";
$conn = mysqli_connect($servername,$username,$password,$database);
if (!$conn) die("Falha na conexão: ".mysqli_connect_error());
mysqli_set_charset($conn,"utf8");
?>
