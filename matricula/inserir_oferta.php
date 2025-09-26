<?php
// inserir_oferta.php

$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

// Conexão com o banco
$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}

// Recebendo dados do formulário
$id_turma = $_POST['id_turma_oferta'] ?? 0;
$id_disc = $_POST['id_disc_oferta'] ?? 0;
$id_prof = $_POST['id_prof_oferta'] ?? 0;
$ano = $_POST['ano_oferta'] ?? 0;
$semestre = $_POST['semestre_oferta'] ?? 0;

// Validando se campos obrigatórios foram preenchidos
if ($id_turma <= 0 || $id_disc <= 0 || $id_prof <= 0 || $ano <= 0 || $semestre <= 0) {
    die("Todos os campos são obrigatórios e devem ser válidos.");
}

// Preparando o insert
$stmt = $con->prepare("INSERT INTO oferta (id_turma, id_disc, id_prof, ano, semestre) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iiiii", $id_turma, $id_disc, $id_prof, $ano, $semestre);

// Executando
if ($stmt->execute()) {
    echo "Oferta cadastrada com sucesso!";
} else {
    // Mostra erro detalhado
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$con->close();
?>