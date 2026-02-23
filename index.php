<?php

    function testarIdade($idade, $nome){
        if ($idade > 18){
            echo "$nome é maior de idade.<br>";
        }else{
            echo"$nome não é maior de idade. <br>";
        }
    }

    testarIdade(25,"João");
?>