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
    SELECT
        id_modelo,
        id_marca,
        nm_modelo
    FROM tb_modelo
    ORDER BY nm_modelo
")->fetchAll(PDO::FETCH_ASSOC);

$veiculos = $pdo->query("
SELECT
    v.*,
    m.nm_marca,
    mo.nm_modelo,
    c.nm_cor,
    ca.ds_cambio,

    GROUP_CONCAT(DISTINCT a.nm_acessorio SEPARATOR ', ') AS acessorios,
    GROUP_CONCAT(DISTINCT cb.ds_combustivel SEPARATOR ', ') AS combustiveis

FROM tb_veiculo v

INNER JOIN tb_modelo mo
    ON v.id_modelo = mo.id_modelo

INNER JOIN tb_marca m
    ON mo.id_marca = m.id_marca

INNER JOIN tb_cor c
    ON v.id_cor = c.id_cor

INNER JOIN tb_cambio ca
    ON v.id_cambio = ca.id_cambio

LEFT JOIN tb_veiculo_acessorio va
    ON v.id_veiculo = va.id_veiculo

LEFT JOIN tb_acessorio a
    ON va.id_acessorio = a.id_acessorio

LEFT JOIN tb_veiculo_combustivel vc
    ON v.id_veiculo = vc.id_veiculo

LEFT JOIN tb_combustivel cb
    ON vc.id_combustivel = cb.id_combustivel

GROUP BY v.id_veiculo

ORDER BY v.id_veiculo DESC
")->fetchAll(PDO::FETCH_ASSOC);

$acessorios = $pdo->query("
    SELECT *
    FROM tb_acessorio
    ORDER BY nm_acessorio
")->fetchAll(PDO::FETCH_ASSOC);

$combustiveis = $pdo->query("
    SELECT *
    FROM tb_combustivel
    ORDER BY ds_combustivel
")->fetchAll(PDO::FETCH_ASSOC);


if(!isset($_SESSION['veiculos'])){
    $_SESSION['veiculos'] = [];
}

if(!isset($_SESSION['marcas'])){
    $_SESSION['marcas'] = [
        "Honda",
        "Toyota",
        "Chevrolet",
        "Volkswagen",
        "Fiat",
        "Hyundai"
    ];
}

if(!isset($_SESSION['cores'])){
    $_SESSION['cores'] = [
        "Preto",
        "Branco",
        "Prata",
        "Cinza",
        "Azul"
    ];
}

if(!isset($_SESSION['cambios'])){
    $_SESSION['cambios'] = [
        "Manual",
        "Automático",
        "CVT"
    ];
}

/*if(!isset($_SESSION['acessorios'])){
    $_SESSION['acessorios'] = [
        "Multimídia",
        "Banco de Couro",
        "Sensor de Ré",
        "Teto Solar"
    ];
}*/


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistema da Concessionária</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1 class="title">Sistema da Concessionária</h1>

    <form action="acoes.php" method="POST">

        <div class="input-plus">
            <select name="marca_select" id="marca_select" required>

                <option value="">Marca</option>

                   <?php foreach($marcas as $marca): ?>

                   <option value="<?= $marca['id_marca'] ?>">
                   <?= $marca['nm_marca'] ?>
                </option>

              <?php endforeach; ?>

            </select>

            <a href="?novo=marca" class="plus-btn">+</a>
        </div>

        <div class="input-plus">

            <select name="modelo" id="modelo" required>

               <option value="">Modelo</option>

                  <?php foreach($modelos as $modelo): ?>

                <option value="<?= $modelo['id_modelo'] ?>">
                   <?= $modelo['nm_modelo'] ?>
                </option>

               <?php endforeach; ?>

            </select>

            <a href="#" class="plus-btn" onclick="abrirModalModelo()">+</a>

        </div>

        <div class="input-plus">

            <select name="cor" required>

              <option value="">Cor</option>

              <?php foreach($cores as $cor): ?>

                <option value="<?= $cor['id_cor'] ?>">
                  <?= $cor['nm_cor'] ?>
                </option>

               <?php endforeach; ?>

            </select>

            <a href="?novo=cor" class="plus-btn">+</a>

        </div>

        <input type="text"
               name="quilometragem"
               placeholder="Quilometragem"
               required>

        <input type="text"
               step="0.01"
               name="valor"
               placeholder="Valor"
               required>

        <input type="text"
               name="ano"
               placeholder="Ano"
               required>

        <input type="text"
               name="chassi"
               placeholder="Chassi"
               maxlength="17"
               required>

        <input type="text"
               name="placa"
               placeholder="Placa"
               maxlength="7"
               required>

        <div class="combustivel-box">

            <h3 class="acessorio-title">
                Acessório
            </h3>
              

            <div class="checkbox-group">

<?php foreach($acessorios as $acessorio): ?>

<label>
    <input
        type="checkbox"
        name="acessorio[]"
        value="<?= $acessorio['id_acessorio'] ?>"
    >

    <?= $acessorio['nm_acessorio'] ?>
</label>

<?php endforeach; ?>

<a href="?novo=acessorio" class="plus-btn">+</a>

</div>

            

        </div>

        <div class="combustivel-box">

            <h3 class="combustivel-title">
                Combustível
            </h3>

            <div class="checkbox-group">

                <?php foreach($combustiveis as $combustivel): ?>

<label>
    <input
        type="checkbox"
        name="combustivel[]"
        value="<?= $combustivel['id_combustivel'] ?>"
    >

    <?= $combustivel['ds_combustivel'] ?>
</label>

<?php endforeach; ?>

            </div>

        </div>

        <div class="input-plus">

            <select name="cambio" required>

              <option value="">Câmbio</option>

              <?php foreach($cambios as $cambio): ?>

                <option value="<?= $cambio['id_cambio'] ?>">
                  <?= $cambio['ds_cambio'] ?>
                </option>

             <?php endforeach; ?>

            </select>

            <a href="?novo=cambio" class="plus-btn">+</a>

        </div>

        <select name="status">

            <option value="Disponível">
                Disponível
            </option>

            <option value="Vendido">
                Vendido
            </option>

        </select>

        <button type="submit" name="adicionar">
            + Adicionar Veículo
        </button>

    </form>

    <?php if(isset($_GET['novo'])): ?>

    <div class="modal-bg">

        <div class="modal">

            <h2>
                Adicionar Novo <?= ucfirst($_GET['novo']) ?>
            </h2>

            <form action="acoes.php" method="POST">

                <input type="hidden"
                       name="tipo"
                       value="<?= $_GET['novo'] ?>">

                <input type="hidden"
                       name="marca_atual"
                       value="<?= $_GET['marca'] ?? '' ?>">

                <input type="text"
                       name="novo_item"
                       placeholder="Digite o novo item"
                       required>

                <button type="submit" name="salvar_item">
                    Salvar
                </button>

                <a href="index.php" class="fechar-modal">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

    <?php endif; ?>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Cor</th>
                    <th>KM</th>
                    <th>Valor</th>
                    <th>Ano</th>
                    <th>Combustível</th>
                    <th>Câmbio</th>
                    <th>Chassi</th>
                    <th>Placa</th>
                    <th>Acessório</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>

            </thead>

            <tbody>

<?php foreach($veiculos as $veiculo): ?>

<tr>

    <td><?= $veiculo['nm_marca'] ?></td>
    <td><?= $veiculo['nm_modelo'] ?></td>
    <td><?= $veiculo['nm_cor'] ?></td>

    <td><?= $veiculo['nr_quilometragem'] ?></td>
    <td>R$ <?= number_format($veiculo['vl_veiculo'], 2, ',', '.') ?></td>
    <td><?= $veiculo['dt_ano'] ?></td>

    <td><?= $veiculo['acessorios'] ?></td>

    <td><?= $veiculo['ds_cambio'] ?></td>

    <td><?= $veiculo['cd_chassi'] ?></td>
    <td><?= $veiculo['cd_placa'] ?></td>

    <td><?= $veiculo['combustiveis'] ?></td>

    <td>
        <span class="status <?= $veiculo['status_veiculo'] == 'Disponível' ? 'available' : 'sold' ?>">
            <?= $veiculo['status_veiculo'] ?>
        </span>
    </td>

    <td class="acoes">

<?php if($veiculo['status_veiculo'] == 'Vendido'): ?>

    <!--<span
        style="background:#9ca3af;color:white;padding:10px 15px;border-radius:12px;font-weight:700;">
        
    </span>!-->

<?php else: ?>

    <a href="editar.php?id=<?= $veiculo['id_veiculo'] ?>"
       style="background:#2563eb;color:white;padding:10px 15px;border-radius:12px;text-decoration:none;font-weight:700;">
       Editar
    </a>

    <a href="acoes.php?excluir=<?= $veiculo['id_veiculo'] ?>"
       onclick="return confirm('Deseja excluir este veículo?')"
       style="background:#ef4444;color:white;padding:10px 15px;border-radius:12px;text-decoration:none;font-weight:700;">
       Excluir
    </a>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>

<?php if(empty($veiculos)): ?>

<tr>
    <td colspan="13">
        Nenhum veículo cadastrado.
    </td>
</tr>

<?php endif; ?>

</tbody>


        </table>

    </div>

</div>



<script>

    const modelos = <?= json_encode($modelos) ?>;

    const marcaSelect = document.getElementById("marca_select");
    const modeloSelect = document.getElementById("modelo");

    marcaSelect.addEventListener("change", function(){

        const marcaId = this.value;

        modeloSelect.innerHTML = '<option value="">Modelo</option>';

        modelos.forEach(modelo => {

            if(modelo.id_marca == marcaId){

                modeloSelect.innerHTML +=
                    `<option value="${modelo.id_modelo}">
                        ${modelo.nm_modelo}
                    </option>`;
            }

        });

    });

    function abrirModalModelo(){

        const marca = document.getElementById("marca_select").value;

        if(marca === ""){
            alert("Selecione uma marca primeiro.");
            return;
        }

        window.location.href =
            "index.php?novo=modelo&marca=" + marca;
    }

</script>

</body>
</html>