<?php
try {
    // Faz a conexão com o banco de dados
    $conectar = new PDO("mysql:host=localhost;port=3306;dbname=fofinho", "root", "");
    $conectar->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
}
?>