<?php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab"; 
$dbname = "matricula_escolar";

// Criando conexão com porta (precisa usar mysqli com host:porta)
$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$logradouro = $_POST['logradouro'];
$numero = $_POST['numero'];
$complemento = $_POST['complemento'];
$bairro = $_POST['bairro'];
$cidade = $_POST['cidade'];
$uf = $_POST['uf'];
$cep = $_POST['cep'];

$sql = "INSERT INTO endereco (logradouro, numero, complemento, bairro, cidade, uf, cep) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na preparação da query: " . $conn->error);
}

// Bind_param: s = string, i = int
$stmt->bind_param("sisssss", $logradouro, $numero, $complemento, $bairro, $cidade, $uf, $cep);

if ($stmt->execute()) {
    echo "Endereço cadastrado com sucesso!<br><a href='index.html'>Voltar</a>";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
