<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #82b7e3;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 700px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        input, select {
            margin-bottom: 15px;
        }
        .btn-yellow {
            width: 100%;
            background-color: #ffc107;
            border: none;
            color: black;
            font-weight: bold;
        }
        .btn-yellow:hover {
            background-color: #e0a800;
        }
        .btn-yellow-link {
            display: block;
            text-align: center;
            width: 100%;
            background-color: #ffc107;
            border: none;
            color: black;
            font-weight: bold;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-yellow-link:hover {
            background-color: #e0a800;
            color: black;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Formulário de Cadastro</h2>
        <form action="cadastrar.php" method="post" class="row g-3">
            
            <!-- Primeira linha -->
            <div class="col-md-6">
                <input type="text" name="nome" class="form-control" placeholder="Nome" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="idade" class="form-control" placeholder="Idade" required min="0">
            </div>
            <div class="col-md-3">
                <input type="text" name="cpf" class="form-control" placeholder="CPF" required pattern="\d{11}" title="Digite 11 números">
            </div>

            <!-- Segunda linha -->
            <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="col-md-6">
                <input type="tel" name="telefone" class="form-control" placeholder="Telefone" required pattern="\d{10,11}" title="Digite 10 ou 11 números">
            </div>

            <!-- Terceira linha -->
            <div class="col-md-12">
                <input type="text" name="endereco" class="form-control" placeholder="Endereço" required>
            </div>

            <!-- Quarta linha -->
            <div class="col-md-6">
                <input type="text" name="curso" class="form-control" placeholder="Curso" required>
            </div>
            <div class="col-md-3">
                <select name="periodo" class="form-control" required>
                    <option value="">Período</option>
                    <option value="1">1º</option>
                    <option value="2">2º</option>
                    <option value="3">3º</option>
                    <option value="4">4º</option>
                    <option value="5">5º</option>
                    <option value="6">6º</option>
                    <option value="7">7º</option>
                    <option value="8">8º</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="situacao" class="form-control" required>
                    <option value="">Situação</option>
                    <option value="ativo">Ativo</option>
                    <option value="inativo">Inativo</option>
                    <option value="concluido">Concluído</option>
                </select>
            </div>

            <!-- Botão Cadastrar -->
            <div class="col-12">
                <input type="submit" class="btn btn-yellow" value="Cadastrar">
            </div>

            <!-- Botão Voltar com a mesma cor -->
            <div class="col-12">
                <a href="index.php" class="btn-yellow-link">Voltar para o Início</a>
            </div>
        </form>
    </div>
</body>
</html>
