<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzaria</title>
    <link rel="stylesheet" href="projeto01/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Projeto Pizzaria RadioButton e CheckBox</h1>

        <form action="" method="post">
            <label for="sabor">Sabor da pizza:</label>
            
            <select name="operacao" id="operacao">
                <option value="1"> Frango com Catupiri - R$ 30,00</option>
                <option value="2"> Muzzarela           - R$ 25,00</option>
                <option value="3"> Calabresa           - R$ 35,00</option>
                <option value="4"> Escalora com Bacon  - R$ 40,00</option>
            </select>
            <fieldset>
                <legend>Adicionais</legend>
                <input type="radio" name="adicional" value="1"> Borda de Catupiri - R$ 5,00 <br>
                <input type="radio" name="adicional" value="2"> Borda de Cheddar -  R$ 7,00<br>
            </fieldset>
            <fieldset>
                <legend>Refrigerantes:</legend>
                <input type="checkbox" name="coca" value="Coca-Cola"> Coca-Cola - R$ 8,00 <br>
                <input type="checkbox" name="guarana" value="Guaraná"> Guaraná  - R$ 6,00 <br>
            </fieldset>
            <br>
            <button type="submit">Calcular</button>
        </form>
        <?php
        calcula();
        ?>
    </div>
</body>

<?php
function calcula(){

    if( $_POST){
        $sabor       = $_POST['sabor'];
        $valor_sabor = 0.00;
        $pedido = "";

        if(isset($_POST['coca'])){
            $valor_coca = 8.00;
            $pedido     .= "Coca-Cola";
        }else{
            $coca = null;
            $valor_coca = 0.00;
        }
        if(isset($_POST['guarana'])){
            $valor_guarana = 6.00;
            $pedido       .= "Guaraná";
        } else{
            $guarana = null;
            $valor_guarana = 0.00;
        }
        if(isset($_POST['adicional'])){
            $adicional    = $_POST['adicional'];
        }else{
            $adicional = null;
        }
        if($adicional == 1){
            $valor_adicional = 5.00;
            $pedido          .= "Borda de Catupiri " ;
        }else if($adicional == 2){
            $valor_adicional = 7.00;
            $pedido          .= "Borda de Cheedar ";
        }else{
            $valor_adicional = 0.00;
        }

        $valor_sabor += $valor_adicional + $valor_coca + $valor_guarana;

        switch ($sabor){
            case '1':
                $sabor = "Frango com Catupri  -R$ 30, 00";
                $valor_sabor += 30.00;
                break;
            case '2' :
                $sabor = "Muzarela - R$ 25,00";
                $valor_sabor = 25.00;
                break;
            case '3':
                $sabor = "Calabresa - R$ 35,00";
                $valor_sabor = 35.00;
                break;
            case '4' : 
                $sabor = "Escarola com Bacon - R$ 40,00";
                $valor_sabor = 40.00;
                break;
        }

        echo "<h2> Pedido : </h2>";
        echo "<p> Sabor : $sabor </p>";
        echo "<p> Adicionais $pedido </p>";
        echo "<h2> Valor Total : R$ " .number_format($valor_sabor, 2, ',','.' ). "</h2>";
    }
}
?>
</html>