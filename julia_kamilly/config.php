<?php
$host = "sql104.infinityfree.com";
$usuario = "if0_40231056";
$senha = "kami7878kami";
$banco = "if0_40231056_juliaekamilly";

$conn = new mysqli($host, $usuario, $senha, $banco);
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>