<?php

function classificarIMC($imc){

    $faixas = [
        ["min" => 0, "max" => 18.5, "classificacao" => "Magreza"],
        ["min" => 18.51, "max" => 24.9, "classificacao" => "Saudável"],
        ["min" => 25.0, "max" => 29.9, "classificacao" => "Sobrepeso"],
        ["min" => 30.0, "max" => 34.9, "classificacao" => "Obesidade Grau I"],
        ["min" => 35.0, "max" => 39.9, "classificacao" => "Obesidade Grau II"],
        ["min" => 39.9, "max" => 100, "classificacao" => "Obesidade Grau III"]
    ];

    foreach($faixas as $faixa){

        if($imc >= $faixa["min"] && $imc <= $faixa["max"]){

            echo "Atenção, seu IMC é $imc, e você está classificado como ".$faixa["classificacao"];

            break;
        }

    }

}

if(isset($_POST["imc"])){

    $valorIMC = $_POST["imc"];

    classificarIMC($valorIMC);

}

?>