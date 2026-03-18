<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calculadora</title>
</head>
<body>
    <fieldset>
        <legend>Calculadora Basica</legend>
        <br>
        <div class="">
            <div class="">
                <form action ="Calculo.php" method="post">

                    <div>
                        <label for =""> Numero 1 </label>         
                        <input type="number" name ="Numero1">    
                    </div>
                    <br>

                    <div>
                     <label for =""> Numero 2 </label>  
                     <input type="number" name ="Numero2"> 
                    </div>
                    <br>
                    <div class="">
                       <button type="submit">Calcular</button>
                    </div>
                    <br>
                    <div class ="">
                        <label>Operaciones</label><br>
                        <input type = "radio" name = "op" value ="1"> Sumar
                        <input type = "radio" name = "op" value ="2"> Restar
                        <input type = "radio" name = "op" value ="3"> Multiplicar
                        <input type = "radio" name = "op" value ="4"> Dividir


                      

                    </div>  
                </form>
            </div>   
        </div>    

 



    </fieldset>
</body>
</html>