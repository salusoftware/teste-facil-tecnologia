<?php
header('Content-Type: text/html; charset=utf-8');
require_once 'classes/DAO/Consulta.php';

$consulta = new \classes\DAO\Consulta();
$data = $consulta->findGroupedResume();
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Resumo de Contratos por Banco e Verba </title>
    <link href="styles/global.css" rel="stylesheet" type="text/css" />
</head>
<body>
<h1>Resumo de Contratos Agrupados</h1>

<table>
    <thead>
    <tr>
        <th>Banco</th>
        <th>Verba</th>
        <th>Data do Contrato Mais Antigo</th>
        <th>Data do Contrato Mais Recente</th>
        <th>Soma do Valor dos Contratos (R$)</th>
    </tr>
    </thead>
    <tbody>
    <?php if (!empty($data)): ?>
        <?php foreach ($data as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item->nome_banco) ?></td>
                <td><?= number_format($item->verba, 2, ',', '.') ?></td>
                <td><?= date('d/m/Y', strtotime($item->data_contrato_mais_antigo)) ?></td>
                <td><?= date('d/m/Y', strtotime($item->data_contrato_mais_recente)) ?></td>
                <td><?= number_format($item->soma_valor_contratos, 2, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="5" class="no-data">Nenhum resultado encontrado.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</body>
</html>