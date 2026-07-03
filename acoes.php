<?php
session_start();

require_once "ligar.php";

if(isset($_POST['adicionar'])){

    $sql = "INSERT INTO tb_veiculo (
                id_modelo,
                id_cor,
                id_cambio,
                id_carroceria,
                status_veiculo,
                cd_placa,
                cd_chassi,
                dt_ano,
                vl_veiculo,
                nr_quilometragem
            )
            VALUES (
                :modelo,
                :cor,
                :cambio,
                1,
                :status,
                :placa,
                :chassi,
                :ano,
                :valor,
                :quilometragem
            )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':modelo' => $_POST['modelo'],
        ':cor' => $_POST['cor'],
        ':cambio' => $_POST['cambio'],
        ':status' => $_POST['status'],
        ':placa' => $_POST['placa'],
        ':chassi' => $_POST['chassi'],
        ':ano' => $_POST['ano'],
        ':valor' => $_POST['valor'],
        ':quilometragem' => $_POST['quilometragem']
    ]);
    $idVeiculo = $pdo->lastInsertId();


if(isset($_POST['acessorio'])){

    foreach($_POST['acessorio'] as $idAcessorio){

        $stmt = $pdo->prepare("
            INSERT INTO tb_veiculo_acessorio
            (id_veiculo, id_acessorio)
            VALUES
            (:veiculo, :acessorio)
        ");

        $stmt->execute([
            ':veiculo' => $idVeiculo,
            ':acessorio' => $idAcessorio
        ]);
    }
}

if(isset($_POST['combustivel'])){

    foreach($_POST['combustivel'] as $idCombustivel){

        $stmt = $pdo->prepare("
            INSERT INTO tb_veiculo_combustivel
            (id_veiculo, id_combustivel)
            VALUES
            (:veiculo, :combustivel)
        ");

        $stmt->execute([
            ':veiculo' => $idVeiculo,
            ':combustivel' => $idCombustivel
        ]);
    }
}

    header("Location: index.php");
    exit;
}



if(isset($_GET['excluir'])){

    $id = (int)$_GET['excluir'];

    $stmt = $pdo->prepare("
    SELECT status_veiculo
    FROM tb_veiculo
    WHERE id_veiculo = :id
");

$stmt->execute([':id' => $id]);

$veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

if($veiculo['status_veiculo'] == 'Vendido'){
    header("Location: index.php");
    exit;
}
$stmt = $pdo->prepare("
    DELETE FROM tb_veiculo_acessorio
    WHERE id_veiculo = :id
");

$stmt->execute([
    ':id' => $id
]);

$stmt = $pdo->prepare("
    DELETE FROM tb_veiculo_combustivel
    WHERE id_veiculo = :id
");

$stmt->execute([
    ':id' => $id
]);

$sql = "DELETE FROM tb_veiculo
        WHERE id_veiculo = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

header("Location: index.php");
exit;

    $sql = "DELETE FROM tb_veiculo
            WHERE id_veiculo = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    header("Location: index.php");
    exit;
}


if(isset($_GET['vender'])){

    $id = (int)$_GET['vender'];

    if(isset($_SESSION['veiculos'][$id])){

        $_SESSION['veiculos'][$id]['status'] = "Vendido";

    }

    header("Location: index.php");
    exit;
}


if(isset($_POST['salvar_item'])){

    $tipo = $_POST['tipo'];
    $novoItem = trim($_POST['novo_item']);

    if($novoItem == ""){
        header("Location: index.php");
        exit;
    }

    switch($tipo){

    case "marca":

        $stmt = $pdo->prepare("
            INSERT INTO tb_marca (nm_marca)
            VALUES (:nome)
        ");

        $stmt->execute([
            ':nome' => $novoItem
        ]);

    break;


    case "cor":

        $stmt = $pdo->prepare("
            INSERT INTO tb_cor (nm_cor)
            VALUES (:nome)
        ");

        $stmt->execute([
            ':nome' => $novoItem
        ]);

    break;


    case "cambio":

        $stmt = $pdo->prepare("
            INSERT INTO tb_cambio (ds_cambio)
            VALUES (:nome)
        ");

        $stmt->execute([
            ':nome' => $novoItem
        ]);

    break;


    case "acessorio":

        $stmt = $pdo->prepare("
            INSERT INTO tb_acessorio (nm_acessorio)
            VALUES (:nome)
        ");

        $stmt->execute([
            ':nome' => $novoItem
        ]);

    break;


    case "modelo":

        if(!empty($_POST['marca_atual'])){

            $stmt = $pdo->prepare("
                INSERT INTO tb_modelo (
                    id_marca,
                    nm_modelo
                )
                VALUES (
                    :marca,
                    :modelo
                )
            ");

            $stmt->execute([
                ':marca' => $_POST['marca_atual'],
                ':modelo' => $novoItem
            ]);
        }

    break;
}

    header("Location: index.php");
    exit;
}

if(isset($_POST['atualizar'])){

    $sql = "
    UPDATE tb_veiculo
    SET
    id_modelo = :modelo,
    id_cor = :cor,
    id_cambio = :cambio,
    nr_quilometragem = :km,
    vl_veiculo = :valor,
    dt_ano = :ano,
    cd_chassi = :chassi,
    cd_placa = :placa,
    status_veiculo = :status
    WHERE id_veiculo = :id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
    ':modelo' => $_POST['modelo'],
    ':cor' => $_POST['cor'],
    ':cambio' => $_POST['cambio'],
    ':km' => $_POST['quilometragem'],
    ':valor' => $_POST['valor'],
    ':ano' => $_POST['ano'],
    ':chassi' => $_POST['chassi'],
    ':placa' => $_POST['placa'],
    ':status' => $_POST['status'],
    ':id' => $_POST['id']
    ]);

    header("Location: index.php");
    exit;
}

header("Location: index.php");
exit;
?>