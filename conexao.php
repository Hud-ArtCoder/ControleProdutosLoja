<?php 
$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'controle_produtos';

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>