<?php
// inserir_disciplina.php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}

$nome = $_POST['nome_disciplina'] ?? '';
$carga_horaria = $_POST['carga_horaria_disciplina'] ?? 0;

$stmt = $con->prepare("INSERT INTO disciplina (nome, carga_horaria) VALUES (?, ?)");
$stmt->bind_param("si", $nome, $carga_horaria);

if ($stmt->execute()) {
    echo "Disciplina cadastrada com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$con->close();
?>