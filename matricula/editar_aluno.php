<?php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab"; 
$dbname = "matricula_escolar";

// Conexão
$con = new mysqli($host, $user, $password, $dbname, $port);
if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}

// Pega o ID do aluno da URL
if (!isset($_GET['id'])) {
    die("ID do aluno não informado.");
}
$id_aluno = intval($_GET['id']);

// Consulta os dados do aluno
$sql = "SELECT * FROM aluno WHERE id_aluno = $id_aluno";
$result = $con->query($sql);
if ($result->num_rows == 0) {
    die("Aluno não encontrado.");
}
$aluno = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 20px auto;
            background-color: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
        }
        h1 {
            text-align: center;
            color: #0B3C61;
        }
        form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        form input, form select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button.submit-btn {
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        button.submit-btn:hover {
            background-color: #0056b3;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h1>Editar Aluno</h1>

<form method="POST" action="atualizar_aluno.php">
    <!-- Envia o ID do aluno escondido -->
    <input type="hidden" name="id_aluno" value="<?php echo $aluno['id_aluno']; ?>" />

    <label for="nome_aluno">Nome</label>
    <input type="text" id="nome_aluno" name="nome_aluno" required value="<?php echo htmlspecialchars($aluno['nome']); ?>" />

    <label for="cpf_aluno">CPF</label>
    <input type="text" id="cpf_aluno" name="cpf_aluno" required value="<?php echo htmlspecialchars($aluno['cpf']); ?>" />

    <label for="data_nasc_aluno">Data de Nascimento</label>
    <input type="date" id="data_nasc_aluno" name="data_nasc_aluno" required value="<?php echo $aluno['data_nasc']; ?>" />

    <label for="sexo_aluno">Sexo</label>
    <select id="sexo_aluno" name="sexo_aluno" required>
        <option value="">Selecione</option>
        <option value="M" <?php if ($aluno['sexo'] == 'M') echo 'selected'; ?>>Masculino</option>
        <option value="F" <?php if ($aluno['sexo'] == 'F') echo 'selected'; ?>>Feminino</option>
        <option value="O" <?php if ($aluno['sexo'] == 'O') echo 'selected'; ?>>Outro</option>
    </select>

    <label for="email_aluno">Email</label>
    <input type="email" id="email_aluno" name="email_aluno" value="<?php echo htmlspecialchars($aluno['email']); ?>" />

    <label for="telefone_aluno">Telefone</label>
    <input type="tel" id="telefone_aluno" name="telefone_aluno" value="<?php echo htmlspecialchars($aluno['telefone']); ?>" />

    <label for="id_endereco_aluno">ID Endereço</label>
    <input type="number" id="id_endereco_aluno" name="id_endereco_aluno" required value="<?php echo htmlspecialchars($aluno['id_endereco']); ?>" />

    <button class="submit-btn" type="submit">Atualizar Aluno</button>
</form>

<p><a href="consultar_aluno.php">⬅ Voltar para consulta</a></p>

</body>
</html>

<?php
$con->close();
?>
