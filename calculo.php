<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rbt12 = floatval($_POST['rbt12']);
    $faturamento = floatval($_POST['faturamento']);
    $setor = $_POST['setor'];

    $tabelas = [
        "comercio" => [
            [180000, 0.04, 0],
            [360000, 0.073, 5940],
            [720000, 0.095, 13860],
            [1800000, 0.107, 22500],
            [3600000, 0.143, 87300],
            [4800000, 0.19, 378000],
        ],
        "industria" => [
            [180000, 0.045, 0],
            [360000, 0.078, 5940],
            [720000, 0.10, 13860],
            [1800000, 0.112, 22500],
            [3600000, 0.147, 87300],
            [4800000, 0.30, 720000],
        ],
        "servicos3" => [
            [180000, 0.06, 0],
            [360000, 0.112, 9360],
            [720000, 0.135, 17640],
            [1800000, 0.16, 35640],
            [3600000, 0.21, 125640],
            [4800000, 0.33, 648000],
        ],
        "servicos4" => [
            [180000, 0.045, 0],
            [360000, 0.09, 8100],
            [720000, 0.102, 12420],
            [1800000, 0.14, 39780],
            [3600000, 0.22, 183780],
            [4800000, 0.33, 828000],
        ]
    ];

    $tabela = $tabelas[$setor] ?? null;

    if ($tabela) {
        $aliquota_nominal = 0;
        $deducao = 0;

        foreach ($tabela as $faixa) {
            if ($rbt12 <= $faixa[0]) {
                $aliquota_nominal = $faixa[1];
                $deducao = $faixa[2];
                break;
            }
        }

        if ($aliquota_nominal > 0) {
            $aliquota_efetiva = (($rbt12 * $aliquota_nominal) - $deducao) / $rbt12;
            $das = $aliquota_efetiva * $faturamento;
        } else {
            $aliquota_efetiva = 0;
            $das = 0;
        }
    } else {
        die("Setor inválido.");
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Resultado do Cálculo</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1>📊 Resultado do Cálculo</h1>
    <p><b>Setor:</b> <?= ucfirst($setor) ?></p>
    <p><b>Receita Bruta (12 meses):</b> R$ <?= number_format($rbt12, 2, ',', '.') ?></p>
    <p><b>Faturamento Mensal:</b> R$ <?= number_format($faturamento, 2, ',', '.') ?></p>
    <p><b>Alíquota Efetiva:</b> <?= number_format($aliquota_efetiva*100, 2, ',', '.') ?>%</p>
    <h2>💵 Valor do DAS: <span style="color:green;">R$ <?= number_format($das, 2, ',', '.') ?></span></h2>
    <a href="index.html" class="btn">🔙 Voltar</a>
  </div>
</body>
</html>
