<?php
// inserir_responsavel.php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}

$nome = $_POST['nome_resp'] ?? '';
$cpf = $_POST['cpf_resp'] ?? '';
$parentesco = $_POST['parentesco_resp'] ?? '';
$email = $_POST['email_resp'] ?? '';
$telefone = $_POST['telefone_resp'] ?? '';
$id_endereco = $_POST['id_endereco_resp'] ?? '';

$stmt = $con->prepare("INSERT INTO responsavel (nome, cpf, parentesco, email, telefone, id_endereco) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssi", $nome, $cpf, $parentesco, $email, $telefone, $id_endereco);

if ($stmt->execute()) {
    echo "Responsável cadastrado com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$con->close();
?>