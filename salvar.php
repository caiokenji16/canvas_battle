<?php

require "conexao.php";

$id = $_POST["id"];
$meio = $_POST["meio"];
$finalizacao = $_POST["finalizacao"];
$fundo = $_POST["fundo"];
$animado = ($_POST["animado"] === "true") ? 1 : 0;

$conexao->execute_query(
    "INSERT INTO avaliacoes (id, meio, finalizacao, fundo, animado) VALUES (?, ?, ?, ?, ?)",
    [$id, $meio, $finalizacao, $fundo, $animado]
);

echo "<h2>Avaliação salva com sucesso!</h2>";