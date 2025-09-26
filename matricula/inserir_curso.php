<?php
// inserir_curso.php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}

$nome = $_POST['nome_curso'] ?? '';
$nivel = $_POST['nivel_curso'] ?? '';
$carga_horaria = $_POST['carga_horaria_curso'] ?? 0;

$stmt = $con->prepare("INSERT INTO curso (nome, nivel, carga_horaria) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $nome, $nivel, $carga_horaria);

if ($stmt->execute()) {
    echo "Curso cadastrado com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$con->close();
?>