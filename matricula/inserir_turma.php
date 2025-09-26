<?php
// inserir_turma.php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}

$id_curso = $_POST['id_curso_turma'] ?? 0;
$codigo = $_POST['codigo_turma'] ?? '';
$turno = $_POST['turno_turma'] ?? '';
$ano = $_POST['ano_turma'] ?? 0;
$semestre = $_POST['semestre_turma'] ?? 0;
$vagas = $_POST['vagas_turma'] ?? 0;

// Novos campos recebidos do formulário
$data_inicio = $_POST['data_inicio_turma'] ?? null;
$data_fim = $_POST['data_fim_turma'] ?? null;

$stmt = $con->prepare("INSERT INTO turma (id_curso, codigo, turno, ano, semestre, vagas, data_inicio, data_fim) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

// Ajuste no bind_param: i=inteiro, s=string (date é string no formato 'YYYY-MM-DD')
$stmt->bind_param("issiiiss", $id_curso, $codigo, $turno, $ano, $semestre, $vagas, $data_inicio, $data_fim);

if ($stmt->execute()) {
    echo "Turma cadastrada com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$con->close();
?>
