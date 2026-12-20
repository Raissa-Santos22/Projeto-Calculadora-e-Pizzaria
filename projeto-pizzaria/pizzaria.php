<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzaria</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="/icon/pizza.png" type="image/png">
</head>

<body>
    <div class="container">
        <h1>Projeto Pizzaria RadioButton e CheckBox</h1>

        <form action="" method="post">
            <label for="sabor">Sabor da pizza:</label>

            <select name="sabor" id="sabor">
                <option value="1">Frango com Catupiri - R$ 30,00</option>
                <option value="2">Mussarela - R$ 25,00</option>
                <option value="3">Calabresa - R$ 35,00</option>
                <option value="4">Escarola com Bacon - R$ 40,00</option>
            </select>

            <fieldset>
                <legend>Adicionais</legend>
                <input type="radio" name="adicional" value="1">
                Borda de Catupiri - R$ 5,00 <br>

                <input type="radio" name="adicional" value="2">
                Borda de Cheddar - R$ 7,00 <br>
            </fieldset>

            <fieldset>
                <legend>Refrigerantes:</legend>
                <input type="checkbox" name="coca" value="Coca-Cola">
                Coca-Cola - R$ 8,00 <br>

                <input type="checkbox" name="guarana" value="Guaraná">
                Guaraná - R$ 6,00 <br>
            </fieldset>

            <br>
            <button type="submit">Calcular</button>
        </form>

        <p>
            <a href="https://www.flaticon.com/free-icons/pizza"
                title="pizza icons">
                Pizza icons created by Magnific - Flaticon
            </a>
        </p>

        <?php
        calcula();
        ?>
    </div>
</body>


<?php

function calcula()
{
    if ($_POST) {
        // traz o sabor escolhido pelo usuario
        $sabor = $_POST['sabor'];
        $valor_sabor = 0.00;
        $pedido = "";

        // verifica se o usuário escolheu coca-cola
        if (isset($_POST['coca'])) {
            $valor_coca = 8.00;
            $pedido .= "Coca-Cola ";
        } else {
            $valor_coca = 0.00;
        }

        // verifica se o usuário escolheu guaraná
        if (isset($_POST['guarana'])) {
            $valor_guarana = 6.00;
            $pedido .= "Guaraná ";
        } else {
            $valor_guarana = 0.00;
        }

        // verifica se o usuário escolheu algum adicional
        if (isset($_POST['adicional'])) {
            $adicional = $_POST['adicional'];
        } else {
            $adicional = null;
        }

        // verifica qual adicional foi escolhido
        if ($adicional == 1) {
            $valor_adicional = 5.00;
            $pedido .= "Borda de Catupiry ";
        } else if ($adicional == 2) {
            $valor_adicional = 7.00;
            $pedido .= "Borda de Cheddar ";
        } else {
            $valor_adicional = 0.00;
        }

        // soma o valor das bebidas e dos adicionais
        $valor_sabor += $valor_adicional + $valor_coca + $valor_guarana;

        // verifica o sabor escolhido e adiciona o valor da pizza
        switch ($sabor) {

            case '1':
                $sabor = "Frango com Catupiry - R$ 30,00";
                $valor_sabor += 30.00;
                break;

            case '2':
                $sabor = "Mussarela - R$ 25,00";
                $valor_sabor += 25.00;
                break;

            case '3':
                $sabor = "Calabresa - R$ 35,00";
                $valor_sabor += 35.00;
                break;

            case '4':
                $sabor = "Escarola com Bacon - R$ 40,00";
                $valor_sabor += 40.00;
                break;
        }

        // exibe o pedido realizado
        echo "<h2>Pedido:</h2>";

        echo "<p>Sabor: $sabor</p>";

        echo "<p>Adicionais e bebidas: $pedido</p>";

        echo "<h2>Valor Total: R$ " . number_format($valor_sabor, 2, ',', '.') . "</h2>";
    }
}

?>