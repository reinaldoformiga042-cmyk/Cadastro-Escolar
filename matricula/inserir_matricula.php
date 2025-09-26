<?php
// inserir_matricula.php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}

$id_aluno = $_POST['id_aluno_matricula'] ?? 0;
$id_turma = $_POST['id_turma_matricula'] ?? 0;
$num_matricula = $_POST['numero_matricula'] ?? '';
$data_matricula = $_POST['data_matricula'] ?? '';
$situacao = $_POST['situacao_matricula'] ?? '';

$stmt = $con->prepare("INSERT INTO matricula (id_aluno, id_turma, numero_matricula, data_matricula, situacao) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iisss", $id_aluno, $id_turma, $num_matricula, $data_matricula, $situacao);

if ($stmt->execute()) {
    echo "Matrícula cadastrada com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$con->close();
?>