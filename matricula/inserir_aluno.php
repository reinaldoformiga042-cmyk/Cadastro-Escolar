<?php
// inserir_aluno.php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}

// Recebe dados do formulário
$nome = $_POST['nome_aluno'] ?? '';
$cpf = $_POST['cpf_aluno'] ?? '';
$data_nasc = $_POST['data_nasc_aluno'] ?? '';
$sexo = $_POST['sexo_aluno'] ?? '';
$email = $_POST['email_aluno'] ?? '';
$telefone = $_POST['telefone_aluno'] ?? '';
$id_endereco = $_POST['id_endereco_aluno'] ?? '';

// Prepare statement para evitar SQL Injection
$stmt = $con->prepare("INSERT INTO aluno (nome, cpf, data_nasc, sexo, email, telefone, id_endereco) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssi", $nome, $cpf, $data_nasc, $sexo, $email, $telefone, $id_endereco);

if ($stmt->execute()) {
    echo "Aluno cadastrado com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$con->close();
?>