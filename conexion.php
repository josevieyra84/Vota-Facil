<?php
//conexion.php
$server = "localhost:3309";
$user = "root";
$pass = "";
$db = "votafacil";


$connect = new mysqli($server, $user, $pass, $db);

if ($connect->connect_error) {
    die("Conexión FALLIDA" . $connect->connect_error );

} else {
    #echo "Conexión EXITOSA";
}
?>
