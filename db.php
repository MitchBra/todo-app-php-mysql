 <?php
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);

$servername = "sql105.infinityfree.com";
$username = "if0_39820001";
$password = "qBRfAEOEeUgwa";
$database = "if0_39820001_todo_app";



$conn = new mysqli($servername, $username, $password, $database); 

if ($conn->connect_error) {
    die(json_encode(['status'=>'error','message'=>'Falha na conexão: '.$conn->connect_error]));
}


$conn->set_charset("utf8mb4");

?