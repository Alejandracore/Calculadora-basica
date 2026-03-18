<?php
$Numero1 = $_POST["Numero1"];
$Numero2 = $_POST["Numero2"];

if(isset($_POST["op"])){

    $op = $_POST["op"];

    if($op == 1){
        $resultado = $Numero1 + $Numero2;
        echo "El resultado es: ". $resultado;
    }

    if ($op == 2){
        $resultado = $Numero1 - $Numero2;
        echo "El resultado es: ". $resultado;
    }

    if ($op == 3){
        $resultado = $Numero1 * $Numero2;
        echo "El resultado es: ". $resultado;
    }

    if($op == 4){
        if ($Numero2 != 0){
            $resultado = $Numero1 / $Numero2;
            echo "El resultado es: ". $resultado;
        }

        else {
            echo "El Numeero2 no puede ser cero en la division";
        }
    }
}
?>