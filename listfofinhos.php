<?php 
include_once "conexao.php";

try {
    $consultar = $conectar->query("SELECT * FROM aluno");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de Pessoas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #82b7e3;">

<section class="tabela-area mt-5">
    <div class="container">
        <a href="index.php" class="btn btn-primary mb-3">Voltar ao Início</a>
        <h2 class="mb-4 text-black">Lista de Pessoas</h2>
        <table class="table table-striped table-bordered shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>CPF</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Endereço</th>
                    <th>Curso</th>
                    <th>Período</th>
                    <th>Situação</th>
                    <th style="width: 150px;">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($linha = $consultar->fetch(PDO::FETCH_ASSOC)) { ?>
                <tr>
                    <td><?= $linha['id'] ?></td>
                    <td><?= $linha['nome'] ?></td>
                    <td><?= $linha['idade'] ?></td>
                    <td><?= $linha['cpf'] ?? '' ?></td>
                    <td><?= $linha['email'] ?? '' ?></td>
                    <td><?= $linha['telefone'] ?? '' ?></td>
                    <td><?= $linha['endereco'] ?? '' ?></td>
                    <td><?= $linha['curso'] ?? '' ?></td>
                    <td><?= $linha['periodo'] ?? '' ?></td>
                    <td><?= $linha['situacao'] ?? '' ?></td>
                    <td>
                        <a href="formEditar.php?id=<?= $linha['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="excluir.php?id=<?= $linha['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este registro?');">Excluir</a>
                    </td>

                </tr>
            <?php } ?>
            </tbody>
        </table>
        <p class="text-white"><?= $consultar->rowCount() ?> registros encontrados.</p>
    </div>
</section>

</body>
</html>
<?php
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Erro: " . $e->getMessage() . "</div>";
}
?>
