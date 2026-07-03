<?php
session_start();

require_once "ligar.php";

$marcas = $pdo->query("SELECT * FROM tb_marca ORDER BY nm_marca")
              ->fetchAll(PDO::FETCH_ASSOC);

$cores = $pdo->query("SELECT * FROM tb_cor ORDER BY nm_cor")
             ->fetchAll(PDO::FETCH_ASSOC);

$cambios = $pdo->query("SELECT * FROM tb_cambio ORDER BY ds_cambio")
               ->fetchAll(PDO::FETCH_ASSOC);

$modelos = $pdo->query("
    SELECT *
    FROM tb_modelo
    ORDER BY nm_modelo
")->fetchAll(PDO::FETCH_ASSOC);

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

$id = (int)$_GET['id'];

$sql = "
SELECT
    v.*,
    m.nm_marca,
    mo.nm_modelo,
    c.nm_cor,
    ca.ds_cambio
FROM tb_veiculo v
INNER JOIN tb_modelo mo ON v.id_modelo = mo.id_modelo
INNER JOIN tb_marca m ON mo.id_marca = m.id_marca
INNER JOIN tb_cor c ON v.id_cor = c.id_cor
INNER JOIN tb_cambio ca ON v.id_cambio = ca.id_cambio
WHERE v.id_veiculo = :id
";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$veiculo){
    header("Location: index.php");
    exit;
}

if($veiculo['status_veiculo'] == 'Vendido'){
    header("Location: index.php");
    exit;
}?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Veículo</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1 class="title"> Editar Veículo</h1>

    <form action="acoes.php" method="POST">

        <input type="hidden" name="id" value="<?= $id ?>">

        <select disabled>
         <?php foreach($marcas as $marca): ?>
           <option
             <?= $marca['nm_marca'] == $veiculo['nm_marca'] ? 'selected' : '' ?>>
             <?= $marca['nm_marca'] ?>
           </option>
           <?php endforeach; ?>
        </select>

        <select name="modelo">
            <?php foreach($modelos as $modelo): ?>
            <option
               value="<?= $modelo['id_modelo'] ?>"
              <?= $modelo['id_modelo'] == $veiculo['id_modelo'] ? 'selected' : '' ?>>
              <?= $modelo['nm_modelo'] ?>
            </option>
            <?php endforeach; ?>
        </select>

        <select name="cor">
          <?php foreach($cores as $cor): ?>
            <option
              value="<?= $cor['id_cor'] ?>"
              <?= $cor['nm_cor'] == $veiculo['nm_cor'] ? 'selected' : '' ?>>
              <?= $cor['nm_cor'] ?>
            </option>
           <?php endforeach; ?>
        </select>

        <input
            type="number"
            name="quilometragem"
            value="<?= $veiculo['nr_quilometragem'] ?>"
            placeholder="Quilometragem"
            required
        >

        <input
            type="number"
            step="0.01"
            name="valor"
            value="<?= $veiculo['vl_veiculo'] ?>"
            placeholder="Valor"
            required
        >

        <input
            type="number"
            name="ano"
            value="<?= $veiculo['dt_ano'] ?>"
            placeholder="Ano"
            required
        >

        <input
            type="text"
            name="chassi"
            value="<?= $veiculo['cd_chassi'] ?>"
            placeholder="Chassi"
            required
        >

        <input
            type="text"
            name="placa"
            value="<?= $veiculo['cd_placa'] ?>"
            placeholder="Placa"
            required
        >

    
        <select name="cambio">
            <?php foreach($cambios as $cambio): ?>
            <option
             value="<?= $cambio['id_cambio'] ?>"
             <?= $cambio['ds_cambio'] == $veiculo['ds_cambio'] ? 'selected' : '' ?>>
             <?= $cambio['ds_cambio'] ?>
            </option>
            <?php endforeach; ?>
        </select>

    

        <select name="status">

            <option
                value="Disponível"
                <?= $veiculo['status_veiculo'] == 'Disponível' ? 'selected' : '' ?>>
                Disponível
            </option>

            <option
                value="Vendido"
                <?= $veiculo['status_veiculo'] == 'Vendido' ? 'selected' : '' ?>>
                Vendido
            </option>

        </select>

        <button type="submit" name="atualizar">
            Salvar Alterações
        </button>

        <a href="index.php" class="fechar-modal">
            Voltar
        </a>

    </form>

</div>

</body>
</html>