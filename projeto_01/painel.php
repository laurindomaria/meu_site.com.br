<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Página da Marib 💖</title>
</head>
<body>
    <h1>Página da Marib 💖</h1>
    <p>Bem-vindo(a) à minha página!</p>
    <img src= "img/esqueleto.jpg"> 
    <a href="nota.php">lançar nota</a>
</body>
</html>

<?php
//gerador de log de acesso
file_put_contents("log.txt",
"Usúario acessou em " .
date ("d/m/Y H:i:s").
"\n", FILE_APPEND);
?>