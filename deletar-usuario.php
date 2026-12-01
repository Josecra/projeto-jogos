<?php
session_start();
require ('conexao.php');
require ('config.php');
require ('config-usuario.php');

echo deletarUsuario($conn);
?>
