<?php
    require_once("funcoes.php"); //Inclui o arquivo com função

    $usuario = $_POST["usuario"] ?? '';
    $senha = $_POST ["senha"] ?? '';

    conecta ($usuario, $senha); // Chama a função
?>