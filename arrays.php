<?php

    $frutas = ["maçã","banana","laranja"];
    echo $frutas[0]; //maçã

     echo "Exemplo com a função COUNT <br>";
     for($i =0; $i < count($frutas); $i++){
        echo "Fruta " . $i+1 . " : ".$frutas[$i]. "<br>";
     }

        echo "Exemplo com a icrementação de uma 2ª variável, rezetanto (i) <br>";
$i =0;
for ($i = $i; $i <= 3; $i++){
    $n = $i +1;
     echo "Fruta $n: $frutas[$i] <br>";
   }  
?>