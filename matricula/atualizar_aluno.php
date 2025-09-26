<?php
// Configurações do banco
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

// Cria conexão
$con = new mysqli($host, $user, $password, $dbname, $port);

// Verifica conexão
if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}

// Verifica se todos os dados foram enviados
if (
    isset($_POST['id_aluno']) &&
    isset($_POST['nome_aluno']) &&
    isset($_POST['cpf_aluno']) &&
    isset($_POST['data_nasc_aluno']) &&
    isset($_POST['sexo_aluno']) &&
    isset($_POST['email_aluno']) &&
    isset($_POST['telefone_aluno']) &&
    isset($_POST['id_endereco_aluno'])
) {
    // Recebe os dados
    $id = intval($_POST['id_aluno']);
    $nome = $con->real_escape_string($_POST['nome_aluno']);
    $cpf = $con->real_escape_string($_POST['cpf_aluno']);
    $data_nasc = $con->real_escape_string($_POST['data_nasc_aluno']);
    $sexo = $con->real_escape_string($_POST['sexo_aluno']);
    $email = $con->real_escape_string($_POST['email_aluno']);
    $telefone = $con->real_escape_string($_POST['telefone_aluno']);
    $id_endereco = intval($_POST['id_endereco_aluno']);

    // Atualiza no banco
    $sql = "UPDATE aluno SET 
                nome = '$nome',
                cpf = '$cpf',
                data_nasc = '$data_nasc',
                sexo = '$sexo',
                email = '$email',
                telefone = '$telefone',
                id_endereco = $id_endereco
            WHERE id_aluno = $id";

    if ($con->query($sql) === TRUE) {
        // Redireciona com sucesso
        header("Location: consultar_aluno.php?status=sucesso");
        exit;
    } else {
        echo "Erro ao atualizar: " . $con->error;
    }
} else {
    echo "Dados incompletos. Verifique o formulário.";
}

$con->close();
?>
