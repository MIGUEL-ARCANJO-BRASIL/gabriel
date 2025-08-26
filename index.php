<?php
include_once "conexao.php";

try {
    $consultar = $conectar->query("SELECT * FROM aluno");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>BEM-VINDO AO FOFINHO</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&display=swap" rel="stylesheet">
<style>
body {
    background-color: #82b7e3;
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 0;
}

.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 4rem 9rem;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: "";
    position: absolute;
    bottom: 0;
    right: 0;
    width: 100%;
    height: 100%;
    background: black;
    clip-path: polygon(40% 100%, 100% 100%, 100% 0);
    z-index: 0;
}

.hero-text {
    max-width: 50%;
    position: relative;
    z-index: 1;
    transform: translateY(-50px);
}

.hero h1 {
    font-family: 'Pacifico', cursive;
    font-size: 4rem;
    font-weight: bold;
    color: black;
    margin-bottom: 1rem;
    white-space: nowrap;
}

.hero p.lead {
    font-size: 1.25rem;
    color: black;
}

.botoes {
    display: flex;
    gap: 20px;
    margin-top: 20px; 
}

.hero-img {
    position: relative;
    z-index: 1;
    align-self: flex-start; /* permite que a imagem se desloque verticalmente */
    margin-top: 50px; /* ajuste esse valor para descer mais ou menos */
}

.hero-img img {
    width: 460px;
    height: auto;
    border-radius: 15px;
}

@media (max-width: 992px) {
    .hero {
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 2rem;
    }
    .hero-text, .hero-img {
        max-width: 100%;
        text-align: center;
    }
    .hero-img {
        margin-top: 20px; /* valor menor para telas pequenas */
    }
    .hero-img img {
        width: 80%;
        height: auto;
        border-radius: 15px;
    }
}
</style>
</head>
<body>

<section class="hero">
    <div class="hero-text">
        <h1>BEM-VINDO AO FOFINHO</h1>
        <p class="lead">ESCOLHA UMA OPÇÃO:</p>
        <div class="botoes">
            <a href="formCadastrar.php" class="btn btn-warning btn-lg">INSERIR</a>
            <a href="listfofinhos.php" class="btn btn-warning btn-lg">FOFINHOS</a>
        </div>
    </div>
    <div class="hero-img">
        <img src="img/fofinhoimg2.png" alt="Fofinho" class="img-fluid rounded">
    </div>
</section>

</body>
</html>
<?php
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Erro: " . $e->getMessage() . "</div>";
}
?>
