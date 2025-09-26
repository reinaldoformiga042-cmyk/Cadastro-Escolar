<?php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab";
$dbname = "matricula_escolar";

// Cria a conexão
$con = new mysqli($host, $user, $password, $dbname, $port);

// Verifica erro na conexão
if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}

// Executa consulta SQL
$sql = "SELECT * FROM endereco";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Endereços</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            background-color: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
        }
        h1 {
            text-align: center;
            color: #0B3C61;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #0B3C61;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #eaeaea;
        }
        a, .btn-atualizar {
            text-decoration: none;
            color: white;
            background-color: #007bff;
            padding: 6px 10px;
            border-radius: 4px;
            display: inline-block;
            margin-right: 5px;
        }
        a:hover, .btn-atualizar:hover {
            background-color: #0056b3;
        }
        button.btn-remover {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        button.btn-remover:hover {
            background-color: #c82333;
        }
        .btn-voltar {
            background-color: #28a745;
            color: white;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
        }
        .btn-voltar:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <h1>Endereços Cadastrados</h1>

    <?php
    if ($result && $result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID Endereço</th>
                <th>Logradouro</th>
                <th>Número</th>
                <th>Complemento</th>
                <th>Bairro</th>
                <th>Cidade</th>
                <th>UF</th>
                <th>CEP</th>
                <th>Ações</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row["id_endereco"]) . "</td>
                    <td>" . htmlspecialchars($row["logradouro"]) . "</td>
                    <td>" . htmlspecialchars($row["numero"]) . "</td>
                    <td>" . ($row["complemento"] !== null ? htmlspecialchars($row["complemento"]) : "") . "</td>
                    <td>" . htmlspecialchars($row["bairro"]) . "</td>
                    <td>" . htmlspecialchars($row["cidade"]) . "</td>
                    <td>" . htmlspecialchars($row["uf"]) . "</td>
                    <td>" . htmlspecialchars($row["cep"]) . "</td>
                    <td>
                        <a class='btn-atualizar' href='editar_endereco.php?id=" . $row["id_endereco"] . "'>Atualizar</a>
                        <form method='POST' action='remover_endereco.php' style='display:inline;' onsubmit='return confirm(\"Deseja realmente remover este endereço?\");'>
                            <input type='hidden' name='id_endereco' value='" . $row["id_endereco"] . "'>
                            <button type='submit' class='btn-remover'>Remover</button>
                        </form>
                    </td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Nenhum endereço encontrado.</p>";
    }

    $con->close();
    ?>

    <p style="margin-top: 20px;">
        <a href="index.html" class="btn-voltar">⬅ Voltar ao sistema</a>
    </p>
</body>
</html>