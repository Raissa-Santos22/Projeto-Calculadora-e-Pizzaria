<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto Calculadora</title>
    <link rel="icon" href="/icones/calculator.png" type="image/png">
    <link rel="stylesheet" href="../css/style.css"
        <body>
    <div class="container">
        <h1>Projeto Calculadora</h1>

        <form method="post" action="">
            <label for="vlr1">Valor 1</label>
            <input type="text" name="vlr1">
            <label for="vlr2">Valor 2</label>
            <input type="text" name="vlr2">

            <select name="operacao" id="operacao">
                <option value="soma">Soma</option>
                <option value="subtracao">Subtração</option>
                <option value="multiplicacao">Multiplicacao</option>
                <option value="divisao">Divisao</option>
            </select>
            <button type="submit">Calcular</button>
        </form>
        <a href="https://www.flaticon.com/free-icons/calculator" title="calculator icons">Calculator icons created by Pixel perfect - Flaticon</a>
        <?php
        // traz os valores digitados pelo usuario e a operação escolhida
        if ($_POST) {
            $valor1 = $_POST['vlr1'];
            $valor2 = $_POST['vlr2'];
            $operacao = $_POST['operacao'];

            echo "<h2>Resultado : </h2>";

            // opções se for : 
            // 1- soma 
            switch ($operacao) {
                case 'soma':
                    echo "<p>$valor1 + $valor2 = " . ($valor1 + $valor2) . "</p>";
                    break;
                // 2- subtracao
                case 'subtracao':
                    echo "<p>$valor1 - $valor2 = " . ($valor1 - $valor2) . "</p>";
                    break;
                // 3- multiplicação
                case 'multiplicacao':
                    echo "<p>$valor1 * $valor2 = " . ($valor1 * $valor2) . "</p>";
                    break;
                // 4- divisão
                case 'divisao':
                    if ($valor2 != 0) {
                        echo "<p>$valor1 / $valor2 = " . ($valor1 / $valor2) . "</p>";
                    } else {
                        echo "<p>Erro : Divisão por zero não é permitida. </p>";
                    }
                    break;
            }
        } else {
            echo "<h2>Resultado:</h2>";
            // traz o resultado
            echo "<p>Aguardando cálculo.. </php>";
        }
        ?>

    </div>
    </body>

</html>