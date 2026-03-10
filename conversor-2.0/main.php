<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moedas</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <h1>Conversor de Moedas</h1>
    </header>

    <section>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <input type="number" name="inputnumber" id="inputnumber" value="<?php echo $inputValue ?>" placeholder="Digite o valor em Real (BRL)">
            <select name="tipo-moeda" id="tipo-moeda" value="<?php echo $moedaEscolhida ?>">
                <option value="USD">Dólar</option>
                <option value="EUR">Euro</option>
                <option value="BTC">Bitcoin</option>
            </select>
            <button type="submit" name="submit-button">Converter</button>
        </form>

        <div>
            <?php
            $url = 'https://economia.awesomeapi.com.br/last/USD-BRL,EUR-BRL,BTC-BRL'; //API gratuita, pode gerar erro "Too Many Requests" em alguns momentos. O erro não é relacionado ao funcionamento do código.
            $data = json_decode(file_get_contents($url), true);

            $USD = $data['USDBRL']['bid'];
            $EUR = $data['EURBRL']['bid'];
            $BTC = $data['BTCBRL']['bid'];

            if ($data === false) {
                echo "Por favor, tente novamente mais tarde!";
            }

            if (isset($_POST["submit-button"])) {

                $inputValue = $_POST['inputnumber'];
                $moedaEscolhida = $_POST['tipo-moeda'];

                if ($moedaEscolhida == 'USD') {
                    $conversao = $inputValue / $USD;
                    echo "Você tem ".number_format($conversao, 2, ',', '.')." USD!";
                } elseif ($moedaEscolhida == 'EUR') {
                    $conversao = $inputValue / $EUR;
                    echo "Você tem ".number_format($conversao, 2, ',', '.')." EUR!";
                } elseif ($moedaEscolhida == 'BTC') {
                    $conversao = $inputValue / $BTC;
                    echo "Você tem ".number_format($conversao, 2, ',', '.')." BTC!";
                }
            }
            ?>
        </div>
    </section>

</body>

</html>