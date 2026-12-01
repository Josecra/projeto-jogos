<?php
session_start();
include 'config.php';

echo verificaMensagem();
echo criaFormularioLogin('autenticar.php');
?>