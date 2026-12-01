<?php
session_start();
require ('conexao.php');
require ('config.php');
require ('config-usuario.php');

$id = $_GET['id'];
echo deletarUsuario($id, $conn);
?>
