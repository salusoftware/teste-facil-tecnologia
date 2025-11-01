<?php
header('Content-Type: text/html; charset=utf-8');
require_once 'classes/DAO/Consulta.php';

$consulta = new \classes\DAO\Consulta();
$data = $consulta->findContracts();
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Listar Contratos Detalhados</title>
    <link href="styles/global.css" rel="stylesheet" type="text/css" />
</head>
<body>

<h1>Listagem de Contratos Detalhados</h1>

<table>
    <thead>
    <tr>
        <th>Banco</th>
        <th>Verba</th>
        <th>Código</th>
        <th>Data de Inclusão</th>
        <th>Valor (R$)</th>
        <th>Prazo (dias)</th>
    </tr>
    </thead>
    <tbody>
    <?php if (!empty($data)): ?>
        <?php foreach ($data as $contrato): ?>
            <tr>
                <td><?= htmlspecialchars($contrato->nome_banco) ?></td>
                <td><?= number_format($contrato->verba, 2, ',', '.') ?></td>
                <td><?= $contrato->codigo_contrato ?></td>
                <td><?= date('d/m/Y H:i', strtotime($contrato->data_inclusao)) ?></td>
                <td><?= number_format($contrato->valor, 2, ',', '.') ?></td>
                <td><?= $contrato->prazo ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="no-data">Nenhum contrato encontrado.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html>