<?php
include_once "conexao.php";

try {
    // Captura e sanitiza os dados do formulário
    $nome      = filter_var($_POST['nome'], FILTER_SANITIZE_STRING);
    $idade     = filter_var($_POST['idade'], FILTER_SANITIZE_NUMBER_INT);
    $cpf       = filter_var($_POST['cpf'], FILTER_SANITIZE_STRING);
    $email     = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $telefone  = filter_var($_POST['telefone'], FILTER_SANITIZE_STRING);
    $endereco  = filter_var($_POST['endereco'], FILTER_SANITIZE_STRING);
    $curso     = filter_var($_POST['curso'], FILTER_SANITIZE_STRING);
    $periodo   = filter_var($_POST['periodo'], FILTER_SANITIZE_STRING);
    $situacao  = filter_var($_POST['situacao'], FILTER_SANITIZE_STRING);

    // Prepara o INSERT
    $insert = $conectar->prepare("INSERT INTO aluno 
        (nome, idade, cpf, email, telefone, endereco, curso, periodo, situacao) 
        VALUES 
        (:nome, :idade, :cpf, :email, :telefone, :endereco, :curso, :periodo, :situacao)");

    // Faz o bind dos valores
    $insert->bindParam(':nome', $nome);
    $insert->bindParam(':idade', $idade);
    $insert->bindParam(':cpf', $cpf);
    $insert->bindParam(':email', $email);
    $insert->bindParam(':telefone', $telefone);
    $insert->bindParam(':endereco', $endereco);
    $insert->bindParam(':curso', $curso);
    $insert->bindParam(':periodo', $periodo);
    $insert->bindParam(':situacao', $situacao);

    // Executa o comando
    $insert->execute();

    header("Location: index.php"); // redireciona após salvar
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
