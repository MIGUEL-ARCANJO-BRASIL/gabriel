<?php
include_once "conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Atualizar os dados no banco
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $cpf = $_POST['cpf'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $curso = $_POST['curso'];
    $periodo = $_POST['periodo'];
    $situacao = $_POST['situacao'];

    $sql = "UPDATE aluno SET nome=:nome, idade=:idade, cpf=:cpf, email=:email, telefone=:telefone, endereco=:endereco, curso=:curso, periodo=:periodo, situacao=:situacao WHERE id=:id";
    $stmt = $conectar->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':idade', $idade);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telefone', $telefone);
    $stmt->bindParam(':endereco', $endereco);
    $stmt->bindParam(':curso', $curso);
    $stmt->bindParam(':periodo', $periodo);
    $stmt->bindParam(':situacao', $situacao);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        header("Location: listfofinhos.php?msg=editado");
        exit;
    } else {
        echo "Erro ao atualizar.";
    }
} else {
    // Exibir formulário com dados carregados
    if (!isset($_GET['id'])) {
        die("ID não informado.");
    }

    $id = $_GET['id'];
    $stmt = $conectar->prepare("SELECT * FROM aluno WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $aluno = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$aluno) {
        die("Registro não encontrado.");
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn-yellow {
            background-color: #FFC107;
            color: black;
            border: none;
        }
        .btn-yellow:hover {
            background-color: #e0a800;
        }
        .btn-red {
            background-color: #DC3545;
            color: white;
            border: none;
        }
        .btn-red:hover {
            background-color: #bd2130;
        }
    </style>
</head>
<body class="p-5" style="background-color:#82b7e3;">
    <div class="container">
        <h2 class="mb-4">Editar Aluno</h2>
        <form action="formEditar.php" method="POST">
            <input type="hidden" name="id" value="<?= $aluno['id'] ?>">

            <div class="mb-3">
                <label class="form-label">Nome:</label>
                <input type="text" name="nome" class="form-control" value="<?= $aluno['nome'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Idade:</label>
                <input type="number" name="idade" class="form-control" value="<?= $aluno['idade'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">CPF:</label>
                <input type="text" name="cpf" class="form-control" value="<?= $aluno['cpf'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" value="<?= $aluno['email'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Telefone:</label>
                <input type="text" name="telefone" class="form-control" value="<?= $aluno['telefone'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Endereço:</label>
                <input type="text" name="endereco" class="form-control" value="<?= $aluno['endereco'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Curso:</label>
                <input type="text" name="curso" class="form-control" value="<?= $aluno['curso'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Período:</label>
                <input type="text" name="periodo" class="form-control" value="<?= $aluno['periodo'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Situação:</label>
                <input type="text" name="situacao" class="form-control" value="<?= $aluno['situacao'] ?>">
            </div>

            <button type="submit" class="btn btn-yellow">Salvar Alterações</button>
            <a href="listfofinhos.php" class="btn btn-red">Cancelar</a>
        </form>
    </div>
</body>
</html>
<?php } ?>
