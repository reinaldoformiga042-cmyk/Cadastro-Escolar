<?php
// inserir_professor.php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}

$nome = $_POST['nome_prof'] ?? '';
$cpf = $_POST['cpf_prof'] ?? '';
$matricula = $_POST['matricula_prof'] ?? '';  // novo campo
$email = $_POST['email_prof'] ?? '';
$telefone = $_POST['telefone_prof'] ?? '';
$id_endereco = $_POST['id_endereco_prof'] ?? '';

// Ajuste na query: adiciona o campo matricula
$stmt = $con->prepare("INSERT INTO professor (nome, cpf, email, telefone, id_endereco, matricula) VALUES (?, ?, ?, ?, ?, ?)");

// Ajusta os tipos no bind_param: s = string, i = integer
// supondo que matricula seja INT no banco
$stmt->bind_param("ssissi", $nome, $cpf, $email, $telefone, $id_endereco, $matricula);

if ($stmt->execute()) {
    echo "Professor cadastrado com sucesso!";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$con->close();
?>
